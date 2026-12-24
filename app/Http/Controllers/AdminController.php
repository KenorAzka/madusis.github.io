<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\Product;
use App\Models\Category;
use App\Services\ActivityLogger;
use App\Models\Debt;
use App\Models\Order;
use App\Models\OrderVoidRequest;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    private function ensureAdmin(): void
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'admin') {
            abort(403, 'Akses khusus admin.');
        }
    }

    /**
     * Menampilkan Dashboard Admin (Tabel Stok & Produk + Live Search)
     */
    public function dashboard()
    {
        $products = Product::with(['category', 'units'])->latest()->get();
        $categories = Category::all();

        return view('admin.dashboard', compact('products', 'categories'));
    }

    /**
     * Menampilkan Halaman Form Tambah Produk Baru
     */
    public function createProduct()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Menampilkan Halaman Form Edit Detail Produk
     */
    public function editProduct($id)
    {
        $product = Product::with('units')->findOrFail($id);
        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Menampilkan Halaman Kelola & Tambah Kategori Baru (Khusus Admin)
     */
    public function createCategory()
    {
        $this->ensureAdmin();

        $categories = Category::withCount('products')
            ->orderBy('name')
            ->get();

        return view('admin.categories.create', compact('categories'));
    }

    /**
     * Menyimpan Kategori Baru ke Database (Khusus Admin)
     */
    public function storeCategory(Request $request)
    {
        $this->ensureAdmin();

        $rawSlug = trim((string) $request->input('slug', ''));
        $normalizedSlug = $rawSlug !== ''
            ? Str::slug($rawSlug)
            : Str::slug((string) $request->input('name', ''));

        $request->merge([
            'slug' => $normalizedSlug !== '' ? $normalizedSlug : null,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => [
                'nullable',
                'string',
                'max:120',
                Rule::unique('categories', 'slug'),
            ],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max'      => 'Nama kategori maksimal 100 karakter.',
            'slug.max'      => 'Slug kategori maksimal 120 karakter.',
            'slug.unique'   => 'Slug kategori sudah digunakan. Gunakan nama atau slug yang berbeda.',
        ]);

        do {
            $categoryId = 'cat-' . strtolower(Str::random(10));
        } while (Category::where('id', $categoryId)->exists());

        $finalSlug = $validated['slug'];
        if (empty($finalSlug)) {
            $baseSlug = Str::slug($validated['name']) ?: 'kategori';
            $candidate = $baseSlug;
            $counter = 2;
            while (Category::where('slug', $candidate)->exists()) {
                $candidate = $baseSlug . '-' . $counter++;
            }
            $finalSlug = $candidate;
        }

        $category = Category::create([
            'id'   => $categoryId,
            'name' => trim($validated['name']),
            'slug' => $finalSlug,
        ]);

        if (class_exists(ActivityLogger::class)) {
            ActivityLogger::record(
                module: 'category',
                action: 'create',
                description: 'Admin menambahkan kategori baru: ' . $category->name . ' (' . $category->id . ')',
                targetId: (string) $category->id
            );
        }

        return redirect()
            ->route('admin.categories.create')
            ->with('success', 'Kategori "' . $category->name . '" berhasil ditambahkan.');
    }

    /**
     * Memperbarui Kategori yang Sudah Ada (Khusus Admin)
     */
    public function updateCategory(Request $request, $id)
    {
        $this->ensureAdmin();

        $category = Category::findOrFail($id);

        $rawSlug = trim((string) $request->input('slug', ''));
        $normalizedSlug = $rawSlug !== ''
            ? Str::slug($rawSlug)
            : Str::slug((string) $request->input('name', ''));

        $request->merge([
            'slug' => $normalizedSlug !== '' ? $normalizedSlug : null,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => [
                'nullable',
                'string',
                'max:120',
                Rule::unique('categories', 'slug')->ignore($category->id, 'id'),
            ],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max'      => 'Nama kategori maksimal 100 karakter.',
            'slug.max'      => 'Slug kategori maksimal 120 karakter.',
            'slug.unique'   => 'Slug kategori sudah digunakan kategori lain.',
        ]);

        $finalSlug = $validated['slug'];
        if (empty($finalSlug)) {
            $baseSlug = Str::slug($validated['name']) ?: 'kategori';
            $candidate = $baseSlug;
            $counter = 2;
            while (Category::where('slug', $candidate)->where('id', '!=', $category->id)->exists()) {
                $candidate = $baseSlug . '-' . $counter++;
            }
            $finalSlug = $candidate;
        }

        $category->update([
            'name' => trim($validated['name']),
            'slug' => $finalSlug,
        ]);

        if (class_exists(ActivityLogger::class)) {
            ActivityLogger::record(
                module: 'category',
                action: 'update',
                description: 'Admin memperbarui kategori: ' . $category->name . ' (' . $category->id . ')',
                targetId: (string) $category->id
            );
        }

        return redirect()
            ->route('admin.categories.create')
            ->with('success', 'Kategori "' . $category->name . '" berhasil diperbarui.');
    }

    /**
     * Menghapus Kategori (Khusus Admin)
     */
    public function destroyCategory($id)
    {
        $this->ensureAdmin();

        $category = Category::withCount('products')->findOrFail($id);

        if ($category->products_count > 0) {
            return redirect()
                ->route('admin.categories.create')
                ->with('error', 'Kategori "' . $category->name . '" tidak bisa dihapus karena masih digunakan oleh ' . $category->products_count . ' produk.');
        }

        $categoryName = $category->name;
        $categoryId = (string) $category->id;
        $category->delete();

        if (class_exists(ActivityLogger::class)) {
            ActivityLogger::record(
                module: 'category',
                action: 'delete',
                description: 'Admin menghapus kategori: ' . $categoryName . ' (' . $categoryId . ')',
                targetId: $categoryId
            );
        }

        return redirect()
            ->route('admin.categories.create')
            ->with('success', 'Kategori "' . $categoryName . '" berhasil dihapus.');
    }

    /**
     * Daftar Antrean & Riwayat Pengajuan Void (Khusus Admin)
     */
    public function voidRequests()
    {
        $this->ensureAdmin();

        $voidRequests = OrderVoidRequest::with([
            'order.user',
            'order.orderItems.product',
            'requester',
            'reviewer',
        ])->latest()->get();

        return view('admin.void-requests.index', compact('voidRequests'));
    }

    /**
     * Menyetujui Pengajuan Void (Rollback Stok Eceran/Multi-Satuan & Utang secara Atomik)
     */
    public function approveVoidRequest(string $id)
    {
        $this->ensureAdmin();
        $admin = Auth::user();

        DB::beginTransaction();
        try {
            $voidRequest = OrderVoidRequest::with(['order.user', 'order.orderItems', 'requester'])
                ->lockForUpdate()
                ->findOrFail($id);

            if ($voidRequest->status !== 'pending') {
                DB::rollBack();
                return redirect()->back()->withErrors(['msg' => 'Pengajuan void ini sudah diproses sebelumnya.']);
            }

            $order = Order::where('id', $voidRequest->order_id)->lockForUpdate()->firstOrFail();

            if ($order->status === 'cancelled') {
                DB::rollBack();
                return redirect()->back()->withErrors(['msg' => 'Transaksi ini sudah dibatalkan sebelumnya.']);
            }

            foreach ($order->orderItems as $item) {
                $product = Product::where('id', $item->product_id)->lockForUpdate()->first();
                if (!$product) {
                    continue;
                }

                $qty = max(0, (int) $item->quantity);
                $packSize = max(1, (int) ($product->pack_size ?? 1));
                $unitName = strtolower(trim((string) ($item->unit_name_snapshot ?? '')));
                $conversionQty = max(1, (int) ($item->conversion_qty ?? 1));

                $isLoose = $packSize > 1 && (
                    $conversionQty < $packSize ||
                    in_array($unitName, ['eceran', 'batang', 'biji', 'sachet'], true)
                );

                if ($isLoose) {
                    $looseToRestore = $qty * $conversionQty;
                    $product->loose_stock = max(0, (int) ($product->loose_stock ?? 0)) + $looseToRestore;

                    if ($product->loose_stock >= $packSize) {
                        $extraPacks = intdiv($product->loose_stock, $packSize);
                        $product->stock = (int) $product->stock + $extraPacks;
                        $product->loose_stock = $product->loose_stock % $packSize;
                    }
                } else {
                    $packsToRestore = ($packSize > 1 && $conversionQty >= $packSize)
                        ? $qty * max(1, (int) round($conversionQty / $packSize))
                        : $qty * $conversionQty;
                    $product->stock = (int) $product->stock + $packsToRestore;
                }

                if ((int) $product->stock > 0 || (int) ($product->loose_stock ?? 0) > 0) {
                    $product->is_available = 1;
                }
                $product->save();
            }

            $debt = Debt::where('order_id', $order->id)->first();
            if ($debt) {
                $debt->delete();
            }

            $previousTotal = (float) $order->total_amount;
            $customerName = $order->user->name ?? 'Pelanggan Umum';

            $order->update([
                'status'        => 'cancelled',
                'total_amount'  => 0,
                'paid_amount'   => 0,
                'change_amount' => 0,
                'void_status'   => 'approved',
                'voided_at'     => now(),
                'voided_by'     => $admin->id,
            ]);

            $voidRequest->update([
                'status'      => 'approved',
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            ActivityLogger::record(
                module: 'order',
                action: 'void_approved',
                description: 'Admin ' . $admin->name . ' MENYETUJUI VOID order #' . $order->id . ' (semula Rp ' . number_format($previousTotal, 0, ',', '.') . ') milik ' . $customerName . ' yang diajukan oleh ' . ($voidRequest->requester->name ?? '-'),
                customerName: $customerName,
                targetId: (string) $order->id,
                meta: [
                    'void_request_id' => $voidRequest->id,
                    'order_id'        => (string) $order->id,
                    'previous_total'  => $previousTotal,
                    'requested_by'    => $voidRequest->requester->name ?? null,
                    'approved_by'     => $admin->name,
                ]
            );

            DB::commit();

            return redirect()->back()->with('success', 'Pengajuan void disetujui. Transaksi dibatalkan dan stok dikembalikan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['msg' => 'Gagal menyetujui void: ' . $e->getMessage()]);
        }
    }

    /**
     * Menolak Pengajuan Void dengan Catatan Admin
     */
    public function rejectVoidRequest(Request $request, string $id)
    {
        $this->ensureAdmin();

        $request->validate([
            'review_note' => 'required|string|min:5|max:500',
        ], [
            'review_note.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $admin = Auth::user();

        DB::beginTransaction();
        try {
            $voidRequest = OrderVoidRequest::with(['order.user', 'requester'])
                ->lockForUpdate()
                ->findOrFail($id);

            if ($voidRequest->status !== 'pending') {
                DB::rollBack();
                return redirect()->back()->withErrors(['msg' => 'Pengajuan void ini sudah diproses sebelumnya.']);
            }

            $voidRequest->update([
                'status'      => 'rejected',
                'reviewed_by' => $admin->id,
                'review_note' => trim($request->review_note),
                'reviewed_at' => now(),
            ]);

            if ($voidRequest->order) {
                $voidRequest->order->update([
                    'void_status' => 'rejected',
                ]);
            }

            $customerName = $voidRequest->order->user->name ?? 'Pelanggan Umum';

            ActivityLogger::record(
                module: 'order',
                action: 'void_rejected',
                description: 'Admin ' . $admin->name . ' MENOLAK VOID order #' . $voidRequest->order_id . '. Catatan: ' . trim($request->review_note),
                customerName: $customerName,
                targetId: (string) $voidRequest->order_id,
                meta: [
                    'void_request_id' => $voidRequest->id,
                    'order_id'        => (string) $voidRequest->order_id,
                    'review_note'     => trim($request->review_note),
                    'rejected_by'     => $admin->name,
                ]
            );

            DB::commit();

            return redirect()->back()->with('success', 'Pengajuan void telah ditolak.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['msg' => 'Gagal menolak void: ' . $e->getMessage()]);
        }
    }
}