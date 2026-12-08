<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\Product;
use App\Models\Category;
use App\Services\ActivityLogger;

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
        $products = Product::with('category')->latest()->get();$categories = Category::all();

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
        $product = Product::findOrFail($id);$categories = Category::all();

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

        $rawSlug = trim((string)$request->input('slug', ''));
        $normalizedSlug =$rawSlug !== ''
            ? Str::slug($rawSlug)
            : Str::slug((string) $request->input('name', ''));

        $request->merge([
            'slug' => $normalizedSlug !== '' ?$normalizedSlug : null,
        ]);

        $validated =$request->validate([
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

        $finalSlug =$validated['slug'];
        if (empty($finalSlug)) {
            $baseSlug = Str::slug($validated['name']) ?: 'kategori';
            $candidate =$baseSlug;
            $counter = 2;
            while (Category::where('slug', $candidate)->exists()) {$candidate = $baseSlug . '-' .$counter++;
            }
            $finalSlug =$candidate;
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
                description: 'Admin menambahkan kategori baru: ' . $category->name . ' (' .$category->id . ')',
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
    public function updateCategory(Request $request,$id)
    {
        $this->ensureAdmin();

        $category = Category::findOrFail($id);

        $rawSlug = trim((string)$request->input('slug', ''));
        $normalizedSlug =$rawSlug !== ''
            ? Str::slug($rawSlug)
            : Str::slug((string) $request->input('name', ''));

        $request->merge([
            'slug' => $normalizedSlug !== '' ?$normalizedSlug : null,
        ]);

        $validated =$request->validate([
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

        $finalSlug =$validated['slug'];
        if (empty($finalSlug)) {
            $baseSlug = Str::slug($validated['name']) ?: 'kategori';
            $candidate =$baseSlug;
            $counter = 2;
            while (Category::where('slug', $candidate)->where('id', '!=', $category->id)->exists()) {$candidate = $baseSlug . '-' .$counter++;
            }
            $finalSlug =$candidate;
        }

        $category->update([
            'name' => trim($validated['name']),
            'slug' => $finalSlug,
        ]);

        if (class_exists(ActivityLogger::class)) {
            ActivityLogger::record(
                module: 'category',
                action: 'update',
                description: 'Admin memperbarui kategori: ' . $category->name . ' (' .$category->id . ')',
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

        $categoryName =$category->name;
        $categoryId = (string)$category->id;
        $category->delete();

        if (class_exists(ActivityLogger::class)) {
            ActivityLogger::record(
                module: 'category',
                action: 'delete',
                description: 'Admin menghapus kategori: ' . $categoryName . ' (' .$categoryId . ')',
                targetId: $categoryId
            );
        }

        return redirect()
            ->route('admin.categories.create')
            ->with('success', 'Kategori "' . $categoryName . '" berhasil dihapus.');
    }
}