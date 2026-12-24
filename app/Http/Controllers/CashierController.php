<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Debt;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderVoidRequest;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\User;
use App\Services\ActivityLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CashierController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $customers = User::where('role', 'customer')->get()->append('buyer_level');
        $categories = Category::all();

        $products = Product::with('units')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })->get();

        $debts = Debt::with(['customer', 'order'])
            ->when($search, function ($query, $search) {
                $query->whereHas('customer', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->get()
            ->groupBy('customer_id')
            ->map(function ($customerDebts) {
                $first = $customerDebts->first();
                $first->total_debt = $customerDebts->sum('total_debt');
                $first->remaining_debt = $customerDebts->sum('remaining_debt');

                if ($first->remaining_debt <= 0) {
                    $first->status = 'paid';
                } elseif ($customerDebts->contains('status', 'partial')) {
                    $first->status = 'partial';
                } else {
                    $first->status = 'unpaid';
                }

                return $first;
            })
            ->values();

        if ($request->ajax() && $request->has('search')) {
            return view('debts.partials.table', compact('debts'));
        }

        return view('cashier.index', compact('customers', 'categories', 'products', 'debts'));
    }

    public function updateProduct(Request $request, $id)
    {
        $request->validate([
            'name'                    => 'required|string|max:255',
            'category_id'             => 'required|exists:categories,id',
            'unit'                    => 'nullable|string|max:32',
            'pack_size'               => 'nullable|integer|min:1',
            'purchase_price'          => 'required|numeric|min:0',
            'selling_price'           => 'required|numeric|min:0',
            'stock'                   => 'required|integer|min:0',
            'loose_stock'             => 'nullable|integer|min:0',
            'is_available'            => 'required|in:0,1',
            'image'                   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'units'                   => 'nullable|array',
            'units.*.unit_name'       => 'nullable|string|max:32',
            'units.*.conversion_qty'  => 'nullable|integer|min:1',
            'units.*.selling_price'   => 'nullable|numeric|min:0',
            'units.*.is_default'      => 'nullable|boolean',
        ]);

        $product = Product::findOrFail($id);
        $baseUnit = strtolower(trim((string) $request->input('unit', $product->unit ?: 'pcs'))) ?: 'pcs';
        $packSize = max(1, (int) $request->input('pack_size', $product->pack_size ?: 1));
        $looseStock = max(0, (int) $request->input('loose_stock', $product->loose_stock ?? 0));

        DB::beginTransaction();
        try {
            $data = [
                'name'           => $request->name,
                'slug'           => Str::slug($request->name),
                'category_id'    => $request->category_id,
                'unit'           => $baseUnit,
                'purchase_price' => $request->purchase_price,
                'selling_price'  => $request->selling_price,
                'stock'          => $request->stock,
                'is_available'   => ($request->stock <= 0 && $looseStock <= 0) ? 0 : $request->is_available,
            ];

            if (Schema::hasColumn('products', 'base_unit')) {
                $data['base_unit'] = $baseUnit;
            }
            if (Schema::hasColumn('products', 'pack_size')) {
                $data['pack_size'] = $packSize;
            }
            if (Schema::hasColumn('products', 'loose_stock')) {
                $data['loose_stock'] = $looseStock;
            }

            if ($request->hasFile('image')) {
                if ($product->image && file_exists(public_path($product->image))) {
                    @unlink(public_path($product->image));
                }
                $image = $request->file('image');
                $imageName = time() . '_' . preg_replace('/\s+/', '_', $image->getClientOriginalName());
                $image->move(public_path('products'), $imageName);
                $data['image'] = 'products/' . $imageName;
            }

            $product->update($data);

            $this->syncProductUnits(
                $product,
                $request->input('units', []),
                $baseUnit,
                (float) $product->selling_price
            );

            ActivityLogger::record(
                module: 'product',
                action: 'updated',
                description: 'Mengubah produk "' . $product->name . '" (harga jual: Rp ' . number_format((float) $product->selling_price, 0, ',', '.') . ', stok: ' . (int) $product->stock . ')',
                targetId: (string) $product->id,
                meta: [
                    'product_id'     => (string) $product->id,
                    'product_name'   => $product->name,
                    'unit'           => $baseUnit,
                    'pack_size'      => $packSize,
                    'purchase_price' => (float) $product->purchase_price,
                    'selling_price'  => (float) $product->selling_price,
                    'stock'          => (int) $product->stock,
                    'loose_stock'    => $looseStock,
                    'is_available'   => (int) $product->is_available,
                ]
            );

            DB::commit();

            return redirect()->route('admin.dashboard')->with('success', "Produk {$product->name} berhasil diperbarui!");
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['msg' => 'Gagal memperbarui produk: ' . $e->getMessage()]);
        }
    }

    public function storeOrder(Request $request)
    {
        $messages = [
            'total_amount.required' => 'Belum ada produk yang dipilih dalam keranjang!',
            'paid_amount.required'  => 'Gagal, Masukkan uang sesuai total atau lebih',
            'paid_amount.numeric'   => 'Gagal, Masukkan uang sesuai total atau lebih',
            'customer_id.required'  => 'Silakan pilih atau masukkan nama pelanggan terlebih dahulu!',
        ];

        $rawCustomerId = $request->customer_id;
        $resolvedCustomerId = $rawCustomerId;

        if ($rawCustomerId && str_starts_with($rawCustomerId, 'NEW:')) {
            $newCustomerName = trim(str_replace('NEW:', '', $rawCustomerId));
            $newCustomer = User::create([
                'id'       => 'usr-' . Str::random(10),
                'name'     => $newCustomerName,
                'email'    => strtolower(preg_replace('/\s+/', '', $newCustomerName)) . rand(100, 999) . '@madusis.local',
                'password' => bcrypt('password123'),
                'role'     => 'customer',
            ]);
            $resolvedCustomerId = $newCustomer->id;
            $request->merge(['customer_id' => $resolvedCustomerId]);
        }

        $request->validate([
            'customer_id'    => 'required|exists:users,id',
            'payment_method' => 'required|in:cash,qris,debt',
            'total_amount'   => 'required|numeric|min:1',
            'paid_amount'    => 'nullable|numeric',
            'tenor_months'   => 'nullable|integer|in:1,2,3',
            'due_date'       => 'nullable|date',
            'cart'           => 'required|array|min:1',
        ], $messages);

        $customer = User::findOrFail($resolvedCustomerId);

        if ($request->payment_method === 'debt' && !$customer->canUseDebt()) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['payment_method' => "Pelanggan {$customer->name} masih Level 1 (Belum memenuhi syarat minimal 5x transaksi atau total belanja Rp 200.000 untuk menggunakan metode Utang)."]);
        }

        $totalAmount = (float) $request->total_amount;
        $rawPaidAmount = (float) ($request->paid_amount ?? 0);

        if ($request->payment_method === 'cash') {
            if ($rawPaidAmount < $totalAmount || $rawPaidAmount <= 0) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['paid_amount' => 'Gagal, Masukkan uang sesuai total atau lebih']);
            }
        }

        $effectivePaidAmount = match ($request->payment_method) {
            'cash'    => $rawPaidAmount,
            'qris'    => $totalAmount,
            'debt'    => min($totalAmount, max(0, $rawPaidAmount)),
            default   => 0,
        };

        $remainingDebt = ($request->payment_method === 'debt')
            ? max(0, $totalAmount - $effectivePaidAmount)
            : 0;

        $changeAmount = ($request->payment_method === 'cash')
            ? max(0, $rawPaidAmount - $totalAmount)
            : 0;

        $hasUnitIdCol = Schema::hasColumn('order_items', 'product_unit_id');
        $hasUnitNameCol = Schema::hasColumn('order_items', 'unit_name_snapshot');
        $hasConvCol = Schema::hasColumn('order_items', 'conversion_snapshot');
        $hasBaseDeductedCol = Schema::hasColumn('order_items', 'base_qty_deducted');
        $hasPacksUnpackedCol = Schema::hasColumn('order_items', 'packs_unpacked');
        $hasLooseDeductedCol = Schema::hasColumn('order_items', 'loose_deducted');
        $hasLooseStockCol = Schema::hasColumn('products', 'loose_stock');

        $hasDebtTenorCol = Schema::hasColumn('debts', 'tenor_months');
        $hasDebtDueDateCol = Schema::hasColumn('debts', 'due_date');

        $maxAllowedTenor = $remainingDebt < 50000 ? 1 : ($remainingDebt <= 100000 ? 2 : 3);
        $requestedTenor = (int) $request->input('tenor_months', 1);
        $tenorMonths = max(1, min($maxAllowedTenor, $requestedTenor));

        $dueDate = $request->filled('due_date')
            ? Carbon::parse($request->input('due_date'))->toDateString()
            : Carbon::now()->addMonthsNoOverflow($tenorMonths)->toDateString();

        DB::beginTransaction();
        try {
            $order = Order::create([
                'id'             => 'mds-' . Str::random(12),
                'user_id'        => $resolvedCustomerId,
                'cashier_id'     => Auth::id(),
                'total_amount'   => $totalAmount,
                'paid_amount'    => $effectivePaidAmount,
                'change_amount'  => $changeAmount,
                'payment_method' => $request->payment_method,
                'status'         => ($request->payment_method === 'debt')
                    ? ($remainingDebt <= 0 ? 'paid' : 'unpaid')
                    : 'paid',
            ]);

            foreach ($request->cart as $item) {
                $product = Product::lockForUpdate()->find($item['product_id']);
                if (!$product) {
                    continue;
                }

                $qty = max(1, (int) ($item['quantity'] ?? 1));
                $selectedUnit = null;

                if (!empty($item['product_unit_id'])) {
                    $selectedUnit = ProductUnit::where('id', $item['product_unit_id'])
                        ->where('product_id', $product->id)
                        ->first();
                }

                if (!$selectedUnit) {
                    $selectedUnit = ProductUnit::where('product_id', $product->id)
                        ->orderByDesc('is_default')
                        ->orderBy('conversion_qty')
                        ->first();
                }

                $conversion = max(1, (int) ($selectedUnit?->conversion_qty ?? 1));
                $unitName = (string) ($selectedUnit?->unit_name ?? ($product->unit ?: 'pcs'));
                $unitNameLower = strtolower(trim($unitName));
                $unitPrice = isset($item['price']) && is_numeric($item['price'])
                    ? (float) $item['price']
                    : (float) ($selectedUnit?->selling_price ?? $product->selling_price);

                $packSize = max(1, (int) ($product->pack_size ?? 1));
                $currentPacks = max(0, (int) $product->stock);
                $currentLoose = $hasLooseStockCol ? max(0, (int) ($product->loose_stock ?? 0)) : 0;

                $isLooseUnit = $hasLooseStockCol
                    && $packSize > 1
                    && (($conversion < $packSize) || in_array($unitNameLower, ['eceran', 'batang', 'biji', 'sachet'], true));

                $packsUnpacked = 0;
                $looseDeducted = 0;

                if ($isLooseUnit) {
                    $neededLoose = $qty * $conversion;
                    $availableTotalLoose = ($currentPacks * $packSize) + $currentLoose;

                    if ($availableTotalLoose < $neededLoose) {
                        throw new \RuntimeException("Stok {$product->name} tidak mencukupi untuk {$qty} {$unitName}.");
                    }

                    if ($currentLoose < $neededLoose) {
                        $packsUnpacked = (int) ceil(($neededLoose - $currentLoose) / $packSize);
                        $currentPacks -= $packsUnpacked;
                        $currentLoose += $packsUnpacked * $packSize;
                    }

                    $currentLoose -= $neededLoose;
                    $looseDeducted = $neededLoose;
                    $baseQtyDeducted = $neededLoose;
                } else {
                    $packsNeeded = ($packSize > 1 && $conversion >= $packSize)
                        ? ($qty * max(1, (int) round($conversion / $packSize)))
                        : ($qty * $conversion);

                    if ($currentPacks < $packsNeeded) {
                        throw new \RuntimeException("Stok {$product->name} tidak mencukupi untuk {$qty} {$unitName} (butuh {$packsNeeded} {$product->unit}).");
                    }

                    $currentPacks -= $packsNeeded;
                    $baseQtyDeducted = $packsNeeded * ($packSize > 1 && $conversion >= $packSize ? $packSize : 1);
                }

                $itemData = [
                    'id'         => 'itm-' . Str::random(10),
                    'order_id'   => $order->id,
                    'product_id' => $product->id,
                    'quantity'   => $qty,
                    'price'      => $unitPrice,
                    'subtotal'   => $unitPrice * $qty,
                ];

                if ($hasUnitIdCol) {
                    $itemData['product_unit_id'] = $selectedUnit?->id;
                }
                if ($hasUnitNameCol) {
                    $itemData['unit_name_snapshot'] = $unitName;
                }
                if ($hasConvCol) {
                    $itemData['conversion_snapshot'] = $conversion;
                }
                if ($hasBaseDeductedCol) {
                    $itemData['base_qty_deducted'] = $baseQtyDeducted;
                }
                if ($hasPacksUnpackedCol) {
                    $itemData['packs_unpacked'] = $packsUnpacked;
                }
                if ($hasLooseDeductedCol) {
                    $itemData['loose_deducted'] = $looseDeducted;
                }

                OrderItem::create($itemData);

                $product->stock = max(0, $currentPacks);
                if ($hasLooseStockCol) {
                    $product->loose_stock = max(0, $currentLoose);
                }
                if ($product->stock <= 0 && (!$hasLooseStockCol || $product->loose_stock <= 0)) {
                    $product->stock = 0;
                    if ($hasLooseStockCol) {
                        $product->loose_stock = 0;
                    }
                    $product->is_available = 0;
                }
                $product->save();
            }

            if ($request->payment_method === 'debt') {
                $debtData = [
                    'id'             => 'dbt-' . Str::random(10),
                    'customer_id'    => $resolvedCustomerId,
                    'order_id'       => $order->id,
                    'total_debt'     => $totalAmount,
                    'remaining_debt' => $remainingDebt,
                    'status'         => ($remainingDebt <= 0)
                        ? 'paid'
                        : ($effectivePaidAmount > 0 ? 'partial' : 'unpaid'),
                ];

                if ($hasDebtTenorCol) {
                    $debtData['tenor_months'] = $tenorMonths;
                }
                if ($hasDebtDueDateCol) {
                    $debtData['due_date'] = $dueDate;
                }

                Debt::create($debtData);
            }

            ActivityLogger::record(
                module: 'order',
                action: 'created',
                description: 'Transaksi order #' . $order->id . ' (' . strtoupper((string) $order->payment_method) . ') sebesar Rp ' . number_format($totalAmount, 0, ',', '.') . ' untuk customer ' . $customer->name,
                customerName: $customer->name,
                targetId: (string) $order->id,
                meta: [
                    'order_id'       => (string) $order->id,
                    'customer_id'    => (string) $customer->id,
                    'payment_method' => $order->payment_method,
                    'total_amount'   => $totalAmount,
                    'paid_amount'    => $effectivePaidAmount,
                    'remaining_debt' => $remainingDebt,
                    'tenor_months'   => $request->payment_method === 'debt' ? $tenorMonths : null,
                    'due_date'       => $request->payment_method === 'debt' ? $dueDate : null,
                ]
            );

            DB::commit();

            $lastOrder = Order::with(['user', 'cashier', 'orderItems.product'])->find($order->id);

            return redirect()
                ->route('cashier.index')
                ->with('success', 'Transaksi berhasil diproses, stok diperbarui, dan level pelanggan diperbarui!')
                ->with('last_order', $lastOrder);
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['msg' => 'Gagal memproses transaksi: ' . $e->getMessage()]);
        }
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name'                    => 'required|string|max:255',
            'category_id'             => 'required|exists:categories,id',
            'unit'                    => 'nullable|string|max:32',
            'pack_size'               => 'nullable|integer|min:1',
            'purchase_price'          => 'required|numeric|min:0',
            'selling_price'           => 'required|numeric|min:0',
            'stock'                   => 'required|integer|min:0',
            'loose_stock'             => 'nullable|integer|min:0',
            'is_available'            => 'required|in:0,1',
            'image'                   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'units'                   => 'nullable|array',
            'units.*.unit_name'       => 'nullable|string|max:32',
            'units.*.conversion_qty'  => 'nullable|integer|min:1',
            'units.*.selling_price'   => 'nullable|numeric|min:0',
            'units.*.is_default'      => 'nullable|boolean',
        ]);

        $baseUnit = strtolower(trim((string) $request->input('unit', 'pcs'))) ?: 'pcs';
        $packSize = max(1, (int) $request->input('pack_size', 1));
        $looseStock = max(0, (int) $request->input('loose_stock', 0));

        DB::beginTransaction();
        try {
            $data = [
                'id'             => 'prd-' . Str::random(10),
                'name'           => $request->name,
                'slug'           => Str::slug($request->name),
                'category_id'    => $request->category_id,
                'unit'           => $baseUnit,
                'purchase_price' => $request->purchase_price,
                'selling_price'  => $request->selling_price,
                'stock'          => $request->stock,
                'is_available'   => ($request->stock <= 0 && $looseStock <= 0) ? 0 : $request->is_available,
            ];

            if (Schema::hasColumn('products', 'base_unit')) {
                $data['base_unit'] = $baseUnit;
            }
            if (Schema::hasColumn('products', 'pack_size')) {
                $data['pack_size'] = $packSize;
            }
            if (Schema::hasColumn('products', 'loose_stock')) {
                $data['loose_stock'] = $looseStock;
            }

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . preg_replace('/\s+/', '_', $image->getClientOriginalName());
                $image->move(public_path('products'), $imageName);
                $data['image'] = 'products/' . $imageName;
            }

            $product = Product::create($data);

            $this->syncProductUnits(
                $product,
                $request->input('units', []),
                $baseUnit,
                (float) $product->selling_price
            );

            ActivityLogger::record(
                module: 'product',
                action: 'created',
                description: 'Menambahkan produk baru "' . $product->name . '" (harga jual: Rp ' . number_format((float) $product->selling_price, 0, ',', '.') . ', stok: ' . (int) $product->stock . ')',
                targetId: (string) $product->id,
                meta: [
                    'product_id'     => (string) $product->id,
                    'product_name'   => $product->name,
                    'unit'           => $baseUnit,
                    'pack_size'      => $packSize,
                    'purchase_price' => (float) $product->purchase_price,
                    'selling_price'  => (float) $product->selling_price,
                    'stock'          => (int) $product->stock,
                    'loose_stock'    => $looseStock,
                    'is_available'   => (int) $product->is_available,
                ]
            );

            DB::commit();

            return redirect()->route('admin.dashboard')->with('success', 'Produk baru berhasil ditambahkan!');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['msg' => 'Gagal menambahkan produk: ' . $e->getMessage()]);
        }
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);

        $productId = (string) $product->id;
        $productName = $product->name;
        $sellingPrice = (float) $product->selling_price;
        $stock = (int) $product->stock;

        if ($product->image && file_exists(public_path($product->image))) {
            @unlink(public_path($product->image));
        }

        $product->delete();

        ActivityLogger::record(
            module: 'product',
            action: 'deleted',
            description: 'Menghapus produk "' . $productName . '" (harga jual: Rp ' . number_format($sellingPrice, 0, ',', '.') . ', sisa stok: ' . $stock . ')',
            targetId: $productId,
            meta: [
                'product_id'    => $productId,
                'product_name'  => $productName,
                'selling_price' => $sellingPrice,
                'stock'         => $stock,
            ]
        );

        return redirect()->route('admin.dashboard')->with('success', "Produk {$productName} berhasil dihapus!");
    }

    public function dailySummary(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $userRole = strtolower((string) ($user?->role ?? ''));
        $isAdmin = ($userRole === 'admin');
        $currentCashierId = $user?->id;

        $today = Carbon::today();
        $todayStart = $today->copy()->startOfDay();
        $todayEnd = $today->copy()->endOfDay();

        $rawMonth = (string) $request->input('month', now()->format('Y-m'));
        try {
            $periodStart = Carbon::createFromFormat('Y-m', $rawMonth)->startOfMonth();
        } catch (\Throwable $e) {
            $periodStart = now()->startOfMonth();
        }
        $periodEnd = $periodStart->copy()->endOfMonth();
        $selectedMonth = $periodStart->format('Y-m');

        $selectedCashierId = $isAdmin ? $request->input('cashier_id') : $currentCashierId;

        // 1. KPI Pendapatan HARI INI
        $todayRevenueQuery = Order::whereBetween('created_at', [$todayStart, $todayEnd])
            ->where('status', '!=', 'cancelled');

        if (!$isAdmin) {
            $todayRevenueQuery->where('cashier_id', $currentCashierId);
        } elseif (!empty($selectedCashierId)) {
            $todayRevenueQuery->where('cashier_id', $selectedCashierId);
        }

        $todayCashQris = (clone $todayRevenueQuery)
            ->where('payment_method', '!=', 'debt')
            ->sum('total_amount');

        $todayDebtDp = (clone $todayRevenueQuery)
            ->where('payment_method', 'debt')
            ->sum('paid_amount');

        $totalHarian = (float) $todayCashQris + (float) $todayDebtDp;

        $debtsQuery = Debt::where('remaining_debt', '>', 0);
        if (!$isAdmin) {
            $debtsQuery->whereHas('order', function ($q) use ($currentCashierId) {
                $q->where('cashier_id', $currentCashierId);
            });
        } elseif (!empty($selectedCashierId)) {
            $debtsQuery->whereHas('order', function ($q) use ($selectedCashierId) {
                $q->where('cashier_id', $selectedCashierId);
            });
        }
        $totalUtang = (float) $debtsQuery->sum('remaining_debt');

        // 2. Riwayat transaksi
        $recentActivitiesQuery = Order::with(['user', 'cashier', 'orderItems.product', 'latestVoidRequest']);
        if ($isAdmin) {
            $recentActivitiesQuery->whereBetween('created_at', [$periodStart, $periodEnd]);
            if (!empty($selectedCashierId)) {
                $recentActivitiesQuery->where('cashier_id', $selectedCashierId);
            }
        } else {
            $recentActivitiesQuery->whereBetween('created_at', [$todayStart, $todayEnd])
                ->where('cashier_id', $currentCashierId);
        }
        $recentActivities = $recentActivitiesQuery->latest()->get();

        // 3. Kasir bertugas hari ini dari activity_logs (khusus role cashier) + fallback orders hari ini
        $cashiers = User::whereRaw('LOWER(role) = ?', ['cashier'])->get();
        $cashierIdsSet = $cashiers->pluck('id')->map(fn ($id) => (string) $id)->flip();
        $cashiersById = $cashiers->keyBy(fn ($u) => (string) $u->id);
        $cashiersByLowerName = $cashiers->keyBy(fn ($u) => strtolower(trim((string) $u->name)));

        $sessionsByUser = collect();
        $logTable = Schema::hasTable('activity_logs')
            ? 'activity_logs'
            : (Schema::hasTable('activity_log') ? 'activity_log' : null);

        $actorCol = null;
        $actionCol = null;
        $propsCol = null;
        $logs = collect();

        if ($logTable) {
            $columns = Schema::getColumnListing($logTable);
            $actorCol = in_array('user_id', $columns, true)
                ? 'user_id'
                : (in_array('actor_id', $columns, true)
                    ? 'actor_id'
                    : (in_array('causer_id', $columns, true) ? 'causer_id' : null));
            $actionCol = in_array('action', $columns, true)
                ? 'action'
                : (in_array('event', $columns, true) ? 'event' : null);
            $propsCol = in_array('meta', $columns, true)
                ? 'meta'
                : (in_array('properties', $columns, true) ? 'properties' : null);

            $logs = DB::table($logTable)
                ->whereBetween('created_at', [$todayStart, $todayEnd])
                ->orderBy('created_at')
                ->get();

            foreach ($logs as $log) {
                $rawAction = strtolower(trim((string) ($actionCol ? ($log->{$actionCol} ?? '') : '')));
                $rawDesc = strtolower((string) ($log->description ?? ''));

                $isLogout = $rawAction === 'logout'
                    || preg_match('/\b(logout|sign[\s_-]*out|keluar)\b/', $rawAction) === 1
                    || preg_match('/\b(logout|sign[\s_-]*out|keluar)\b/', $rawDesc) === 1;
                $isLogin = !$isLogout && (
                    $rawAction === 'login'
                    || preg_match('/\b(login|sign[\s_-]*in|masuk)\b/', $rawAction) === 1
                    || preg_match('/\b(login|sign[\s_-]*in|masuk)\b/', $rawDesc) === 1
                );

                if (!$isLogin && !$isLogout) {
                    continue;
                }

                $userId = $actorCol ? ($log->{$actorCol} ?? null) : null;

                if (!$userId && $propsCol && !empty($log->{$propsCol})) {
                    $decoded = is_array($log->{$propsCol})
                        ? $log->{$propsCol}
                        : json_decode((string) $log->{$propsCol}, true);
                    if (is_array($decoded)) {
                        $userId = $decoded['user_id'] ?? $decoded['actor_id'] ?? $decoded['causer_id'] ?? null;
                    }
                }

                if (!$userId && $rawDesc !== '') {
                    foreach ($cashiersByLowerName as $lowerName => $cashierUser) {
                        if ($lowerName !== '' && str_contains($rawDesc, $lowerName)) {
                            $userId = $cashierUser->id;
                            break;
                        }
                    }
                }

                $userKey = (string) $userId;
                if ($userKey === '' || !$cashierIdsSet->has($userKey)) {
                    continue;
                }

                $entry = $sessionsByUser->get($userKey, [
                    'user_id'    => $userId,
                    'login_at'   => null,
                    'logout_at'  => null,
                    'last_event' => null,
                ]);

                $timeStr = Carbon::parse($log->created_at)->format('H:i');

                if ($isLogin) {
                    if (!$entry['login_at']) {
                        $entry['login_at'] = $timeStr;
                    }
                    $entry['logout_at'] = null;
                    $entry['last_event'] = 'login';
                }

                if ($isLogout) {
                    $entry['logout_at'] = $timeStr;
                    $entry['last_event'] = 'logout';
                }

                $sessionsByUser->put($userKey, $entry);
            }
        }

        $todayOrdersQuery = Order::with('cashier')
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->where('status', '!=', 'cancelled');

        if (!$isAdmin) {
            $todayOrdersQuery->where('cashier_id', $currentCashierId);
        }

        $ordersByCashier = $todayOrdersQuery->get()
            ->groupBy(fn ($o) => (string) $o->cashier_id)
            ->filter(fn ($orders, $key) => $cashierIdsSet->has((string) $key));

        $dutyUserKeys = $sessionsByUser->keys()
            ->merge($ordersByCashier->keys())
            ->filter()
            ->unique();

        $dutyCashiers = $dutyUserKeys->map(function ($key) use ($cashiersById, $sessionsByUser, $ordersByCashier) {
            $dutyUser = $cashiersById->get($key);
            $userOrders = $ordersByCashier->get($key, collect());
            $session = $sessionsByUser->get($key);

            $loginAt = $session['login_at'] ?? optional($userOrders->min('created_at'))->format('H:i');
            $lastEvent = $session['last_event'] ?? null;

            $isActive = $lastEvent === 'login'
                || ($lastEvent === null && !empty($loginAt) && empty($session['logout_at']) && $userOrders->isNotEmpty());

            $logoutAt = $isActive ? null : ($session['logout_at'] ?? null);

            $revenue = $userOrders->sum(function ($ord) {
                return $ord->payment_method === 'debt'
                    ? (float) $ord->paid_amount
                    : (float) $ord->total_amount;
            });

            return [
                'name'        => $dutyUser->name ?? optional($userOrders->first()?->cashier)->name ?? 'Kasir #' . $key,
                'login_at'    => $loginAt,
                'logout_at'   => $logoutAt,
                'is_active'   => $isActive,
                'order_count' => $userOrders->count(),
                'revenue'     => (float) $revenue,
            ];
        })->values();

        $cashierOptions = $isAdmin
            ? $cashiers->sortBy('name')->values()->map(fn ($c) => (object) ['id' => $c->id, 'name' => $c->name])
            : collect();

        // 4. Durasi shift kasir hari ini (berhenti saat logout, reset saat ganti hari)
        $currentUserKey = (string) $currentCashierId;
        $currentSession = $sessionsByUser->get($currentUserKey);
        $firstTodayOrder = $ordersByCashier->get($currentUserKey, collect())->min('created_at');

        $shiftStartedAt = null;
        $shiftEndedAt = null;
        $isShiftActive = false;

        if ($logTable && !empty($currentCashierId) && $logs->isNotEmpty()) {
            $userAuthLogs = $logs->filter(function ($row) use ($actorCol, $actionCol, $currentCashierId) {
                $rowActor = $actorCol ? (string) ($row->{$actorCol} ?? '') : '';
                if ($rowActor !== (string) $currentCashierId) {
                    return false;
                }
                $act = strtolower(trim((string) ($actionCol ? ($row->{$actionCol} ?? '') : '')));
                $desc = strtolower((string) ($row->description ?? ''));

                $isLogout = $act === 'logout' || preg_match('/\b(logout|sign[\s_-]*out|keluar)\b/', $desc) === 1;
                $isLogin = !$isLogout && ($act === 'login' || preg_match('/\b(login|sign[\s_-]*in|masuk)\b/', $desc) === 1);

                return $isLogin || $isLogout;
            });

            $firstLoginRow = $userAuthLogs->first(function ($row) use ($actionCol) {
                $act = strtolower(trim((string) ($actionCol ? ($row->{$actionCol} ?? '') : '')));
                $desc = strtolower((string) ($row->description ?? ''));
                return $act === 'login' || preg_match('/\b(login|sign[\s_-]*in|masuk)\b/', $desc) === 1;
            });

            $lastAuthRow = $userAuthLogs->last();

            if ($firstLoginRow && !empty($firstLoginRow->created_at)) {
                $shiftStartedAt = Carbon::parse($firstLoginRow->created_at);
            }

            if ($lastAuthRow) {
                $lastAct = strtolower(trim((string) ($actionCol ? ($lastAuthRow->{$actionCol} ?? '') : '')));
                $lastDesc = strtolower((string) ($lastAuthRow->description ?? ''));
                $lastIsLogout = $lastAct === 'logout' || preg_match('/\b(logout|sign[\s_-]*out|keluar)\b/', $lastDesc) === 1;

                if ($lastIsLogout) {
                    $isShiftActive = false;
                    $shiftEndedAt = Carbon::parse($lastAuthRow->created_at);
                } else {
                    $isShiftActive = true;
                }
            }
        }

        if (!$shiftStartedAt && $firstTodayOrder) {
            $shiftStartedAt = Carbon::parse($firstTodayOrder);
            $isShiftActive = ($currentSession['last_event'] ?? null) !== 'logout';
            if (!$isShiftActive && !empty($currentSession['logout_at'])) {
                $shiftEndedAt = Carbon::createFromFormat('Y-m-d H:i', $today->toDateString() . ' ' . $currentSession['logout_at']);
            }
        }

        $shiftDurationSeconds = 0;
        if ($shiftStartedAt) {
            $endReference = $isShiftActive
                ? Carbon::now()
                : ($shiftEndedAt ?: $shiftStartedAt);
            $shiftDurationSeconds = max(0, $shiftStartedAt->diffInSeconds($endReference, false));
        }

        $shiftStartedAtIso = $shiftStartedAt ? $shiftStartedAt->toIso8601String() : null;
        $shiftStartLabel = $shiftStartedAt ? $shiftStartedAt->format('H:i') . ' WIB' : 'Belum tercatat';

        return view('cashier.summary', compact(
            'totalHarian',
            'totalUtang',
            'recentActivities',
            'isAdmin',
            'userRole',
            'selectedMonth',
            'selectedCashierId',
            'cashierOptions',
            'dutyCashiers',
            'shiftStartedAtIso',
            'shiftStartLabel',
            'shiftDurationSeconds',
            'isShiftActive'
        ));
    }

    public function voidOrder(Request $request, string $id)
    {
        $request->validate([
            'owner_password' => 'required|string',
        ], [
            'owner_password.required' => 'Password otorisasi Owner/Admin wajib diisi untuk melakukan Void!',
        ]);

        $authorizedUser = User::whereIn('role', ['owner', 'admin'])->get()->first(function ($user) use ($request) {
            return Hash::check($request->owner_password, $user->password);
        });

        if (!$authorizedUser) {
            return redirect()->back()->withErrors(['owner_password' => 'Otorisasi ditolak! Password Owner atau Admin salah.']);
        }

        /** @var \App\Models\User|null $currentUser */
        $currentUser = Auth::user();
        $isAdmin = ($currentUser?->role === 'admin');
        $hasLooseStockCol = Schema::hasColumn('products', 'loose_stock');

        DB::beginTransaction();
        try {
            $orderQuery = Order::with(['user', 'orderItems.product']);
            if (!$isAdmin) {
                $orderQuery->where('cashier_id', $currentUser?->id);
            }
            $order = $orderQuery->findOrFail($id);

            if ($order->status === 'cancelled') {
                return redirect()->back()->withErrors(['msg' => 'Transaksi ini sudah dibatalkan sebelumnya!']);
            }

            foreach ($order->orderItems as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);
                if ($product) {
                    $restorePacks = (int) ($item->packs_unpacked ?? 0);
                    $restoreLoose = (int) ($item->loose_deducted ?? 0);

                    if ($restorePacks === 0 && $restoreLoose === 0) {
                        $conversion = max(1, (int) ($item->conversion_snapshot ?? 1));
                        $packSize = max(1, (int) ($product->pack_size ?? 1));
                        $fallbackBase = (int) ($item->base_qty_deducted ?? ($item->quantity * $conversion));

                        if ($hasLooseStockCol && $packSize > 1 && $conversion < $packSize) {
                            $restoreLoose = $fallbackBase;
                        } else {
                            $restorePacks = $fallbackBase;
                        }
                    }

                    $product->stock = (int) $product->stock + $restorePacks;
                    if ($hasLooseStockCol) {
                        $product->loose_stock = (int) ($product->loose_stock ?? 0) + $restoreLoose;
                    }
                    if ($product->stock > 0 || ($hasLooseStockCol && (int) $product->loose_stock > 0)) {
                        $product->is_available = 1;
                    }
                    $product->save();
                }
            }

            $debt = Debt::where('order_id', $order->id)->first();
            if ($debt) {
                $debt->delete();
            }

            $previousTotal = (float) $order->total_amount;
            $customerName = $order->user->name ?? 'Pelanggan Umum';

            $order->status = 'cancelled';
            $order->total_amount = 0;
            $order->paid_amount = 0;
            $order->change_amount = 0;
            $order->save();

            ActivityLogger::record(
                module: 'order',
                action: 'void',
                description: 'Membatalkan (VOID) order #' . $order->id . ' (semula Rp ' . number_format($previousTotal, 0, ',', '.') . ') milik customer ' . $customerName . ' — diotorisasi oleh ' . $authorizedUser->name,
                customerName: $customerName,
                targetId: (string) $order->id,
                meta: [
                    'order_id'       => (string) $order->id,
                    'previous_total' => $previousTotal,
                    'authorized_by'  => $authorizedUser->name,
                ]
            );

            DB::commit();

            return redirect()->back()->with('success', 'Transaksi berhasil di-void oleh ' . $authorizedUser->name . '! Stok produk telah dikembalikan otomatis.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['msg' => 'Gagal membatalkan transaksi: ' . $e->getMessage()]);
        }
    }

    public function requestVoid(Request $request, string $id)
    {
        $request->validate([
            'reason' => 'required|string|min:10|max:500',
        ], [
            'reason.required' => 'Alasan pengajuan void wajib diisi.',
            'reason.min'      => 'Alasan pengajuan void minimal 10 karakter.',
        ]);

        /** @var \App\Models\User|null $currentUser */
        $currentUser = Auth::user();
        $isPrivileged = in_array($currentUser?->role, ['admin', 'owner'], true);

        $orderQuery = Order::with('user');
        if (!$isPrivileged) {
            $orderQuery->where('cashier_id', $currentUser?->id);
        }
        $order = $orderQuery->findOrFail($id);

        if ($order->status === 'cancelled') {
            return redirect()->back()->withErrors(['msg' => 'Transaksi ini sudah di-void.']);
        }

        if ($order->void_status === 'pending') {
            return redirect()->back()->withErrors(['msg' => 'Pengajuan void untuk transaksi ini sedang menunggu persetujuan admin.']);
        }

        DB::beginTransaction();
        try {
            $voidRequest = OrderVoidRequest::create([
                'id'           => 'vdr-' . Str::random(10),
                'order_id'     => $order->id,
                'requested_by' => $currentUser->id,
                'reason'       => trim($request->reason),
                'status'       => 'pending',
            ]);

            $order->update([
                'void_status' => 'pending',
                'void_reason' => trim($request->reason),
            ]);

            $customerName = $order->user->name ?? 'Pelanggan Umum';

            ActivityLogger::record(
                module: 'order',
                action: 'void_requested',
                description: 'Kasir ' . $currentUser->name . ' mengajukan VOID untuk order #' . $order->id . ' milik ' . $customerName . '. Alasan: ' . trim($request->reason),
                customerName: $customerName,
                targetId: (string) $order->id,
                meta: [
                    'void_request_id' => $voidRequest->id,
                    'order_id'        => (string) $order->id,
                    'total_amount'    => (float) $order->total_amount,
                    'reason'          => trim($request->reason),
                ]
            );

            DB::commit();

            return redirect()->back()->with('success', 'Pengajuan void berhasil dikirim dan menunggu persetujuan admin.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['msg' => 'Gagal mengajukan void: ' . $e->getMessage()]);
        }
    }

    private function syncProductUnits(Product $product, array $unitsInput, string $baseUnit, float $baseSellingPrice): void
    {
        $normalizedBase = strtolower(trim($baseUnit)) ?: 'pcs';

        $rows = collect($unitsInput)
            ->filter(fn ($row) => filled($row['unit_name'] ?? null))
            ->map(function ($row) use ($normalizedBase, $baseSellingPrice) {
                $name = strtolower(trim((string) $row['unit_name']));
                $isBase = ($name === $normalizedBase);

                return [
                    'unit_name'      => $name,
                    'conversion_qty' => $isBase ? 1 : max(1, (int) ($row['conversion_qty'] ?? 1)),
                    'selling_price'  => (isset($row['selling_price']) && $row['selling_price'] !== '')
                        ? max(0, (float) $row['selling_price'])
                        : (float) $baseSellingPrice,
                    'is_default'     => !empty($row['is_default']),
                ];
            })
            ->keyBy('unit_name');

        if (!$rows->has($normalizedBase)) {
            $rows->prepend([
                'unit_name'      => $normalizedBase,
                'conversion_qty' => 1,
                'selling_price'  => (float) $baseSellingPrice,
                'is_default'     => true,
            ], $normalizedBase);
        }

        $defaultKey = $rows->first(fn ($r) => $r['is_default'])['unit_name'] ?? $normalizedBase;
        $keepNames = [];

        foreach ($rows as $name => $row) {
            $product->units()->updateOrCreate(
                ['unit_name' => $name],
                [
                    'conversion_qty' => $row['conversion_qty'],
                    'selling_price'  => $row['selling_price'],
                    'is_default'     => ($name === $defaultKey),
                ]
            );
            $keepNames[] = $name;
        }

        $product->units()->whereNotIn('unit_name', $keepNames)->delete();
    }
}