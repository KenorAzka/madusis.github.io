<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Debt;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CashierController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $customers = User::where('role', 'customer')->get()->append('buyer_level');
        $categories = Category::all();

        $products = Product::when($search, function ($query, $search) {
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
            'name'           => 'required|string|max:255',
            'category_id'    => 'required|exists:categories,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price'  => 'required|numeric|min:0',
            'stock'          => 'required|integer|min:0',
            'is_available'   => 'required|in:0,1',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $product = Product::findOrFail($id);

        $data = [
            'name'           => $request->name,
            'slug'           => Str::slug($request->name),
            'category_id'    => $request->category_id,
            'purchase_price' => $request->purchase_price,
            'selling_price'  => $request->selling_price,
            'stock'          => $request->stock,
            'is_available'   => ($request->stock <= 0) ? 0 : $request->is_available,
        ];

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

        ActivityLogger::record(
            module: 'product',
            action: 'updated',
            description: 'Mengubah produk "' . $product->name . '" (harga jual: Rp ' . number_format((float) $product->selling_price, 0, ',', '.') . ', stok: ' . (int) $product->stock . ')',
            targetId: (string) $product->id,
            meta: [
                'product_id'     => (string) $product->id,
                'product_name'   => $product->name,
                'purchase_price' => (float) $product->purchase_price,
                'selling_price'  => (float) $product->selling_price,
                'stock'          => (int) $product->stock,
                'is_available'   => (int) $product->is_available,
            ]
        );

        return redirect()->route('admin.dashboard')->with('success', "Produk {$product->name} berhasil diperbarui!");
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
                $product = Product::find($item['product_id']);
                if ($product) {
                    OrderItem::create([
                        'id'         => 'itm-' . Str::random(10),
                        'order_id'   => $order->id,
                        'product_id' => $product->id,
                        'quantity'   => $item['quantity'],
                        'price'      => $product->selling_price,
                        'subtotal'   => $product->selling_price * $item['quantity'],
                    ]);

                    $product->stock -= $item['quantity'];
                    if ($product->stock < 0) {
                        $product->stock = 0;
                    }
                    if ($product->stock == 0) {
                        $product->is_available = 0;
                    }
                    $product->save();
                }
            }

            if ($request->payment_method === 'debt') {
                Debt::create([
                    'id'             => 'dbt-' . Str::random(10),
                    'customer_id'    => $resolvedCustomerId,
                    'order_id'       => $order->id,
                    'total_debt'     => $totalAmount,
                    'remaining_debt' => $remainingDebt,
                    'status'         => ($remainingDebt <= 0)
                        ? 'paid'
                        : ($effectivePaidAmount > 0 ? 'partial' : 'unpaid'),
                ]);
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
                ]
            );

            DB::commit();

            $lastOrder = Order::with(['user', 'cashier', 'orderItems.product'])->find($order->id);

            return redirect()
                ->route('cashier.index')
                ->with('success', 'Transaksi berhasil diproses, stok diperbarui, dan level pelanggan diperbarui!')
                ->with('last_order', $lastOrder);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['msg' => 'Gagal memproses transaksi: ' . $e->getMessage()]);
        }
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'category_id'    => 'required|exists:categories,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price'  => 'required|numeric|min:0',
            'stock'          => 'required|integer|min:0',
            'is_available'   => 'required|in:0,1',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = [
            'id'             => 'prd-' . Str::random(10),
            'name'           => $request->name,
            'slug'           => Str::slug($request->name),
            'category_id'    => $request->category_id,
            'purchase_price' => $request->purchase_price,
            'selling_price'  => $request->selling_price,
            'stock'          => $request->stock,
            'is_available'   => ($request->stock <= 0) ? 0 : $request->is_available,
        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . preg_replace('/\s+/', '_', $image->getClientOriginalName());
            $image->move(public_path('products'), $imageName);
            $data['image'] = 'products/' . $imageName;
        }

        $product = Product::create($data);

        ActivityLogger::record(
            module: 'product',
            action: 'created',
            description: 'Menambahkan produk baru "' . $product->name . '" (harga jual: Rp ' . number_format((float) $product->selling_price, 0, ',', '.') . ', stok: ' . (int) $product->stock . ')',
            targetId: (string) $product->id,
            meta: [
                'product_id'     => (string) $product->id,
                'product_name'   => $product->name,
                'purchase_price' => (float) $product->purchase_price,
                'selling_price'  => (float) $product->selling_price,
                'stock'          => (int) $product->stock,
                'is_available'   => (int) $product->is_available,
            ]
        );

        return redirect()->route('admin.dashboard')->with('success', 'Produk baru berhasil ditambahkan!');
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
        $today = now()->toDateString();
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $isAdmin = ($user?->role === 'admin');
        $currentCashierId = $user?->id;

        $ordersQuery = Order::whereDate('created_at', $today);
        $debtsQuery = Debt::where('remaining_debt', '>', 0);

        if (!$isAdmin) {
            $ordersQuery->where('cashier_id', $currentCashierId);
            $debtsQuery->whereHas('order', function ($q) use ($currentCashierId) {
                $q->where('cashier_id', $currentCashierId);
            });
        }

        $todayCashQris = (clone $ordersQuery)
            ->where('status', '!=', 'cancelled')
            ->where('payment_method', '!=', 'debt')
            ->sum('total_amount');

        $todayDebtDp = (clone $ordersQuery)
            ->where('status', '!=', 'cancelled')
            ->where('payment_method', 'debt')
            ->sum('paid_amount');

        $totalHarian = (float) $todayCashQris + (float) $todayDebtDp;
        $totalUtang = (float) $debtsQuery->sum('remaining_debt');

        $recentActivitiesQuery = Order::with(['user', 'cashier', 'orderItems.product'])
            ->whereDate('created_at', $today);

        if (!$isAdmin) {
            $recentActivitiesQuery->where('cashier_id', $currentCashierId);
        }

        $recentActivities = $recentActivitiesQuery->latest()->get();

        return view('cashier.summary', compact(
            'totalHarian',
            'totalUtang',
            'recentActivities',
            'isAdmin'
        ));
    }

    public function voidOrder(Request $request, string $id)
    {
        $request->validate([
            'owner_password' => 'required|string',
        ], [
            'owner_password.required' => 'Password otorisasi Owner/Admin wajib diisi untuk melakukan Void!'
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
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->stock += $item->quantity;
                    if ($product->stock > 0) {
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
}