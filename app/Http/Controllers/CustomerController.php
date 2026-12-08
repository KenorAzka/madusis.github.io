<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\Product;
use App\Models\Category;
use App\Models\Debt;
use App\Services\ActivityLogger;
use Illuminate\Support\Str;
use app\Models\User;

class CustomerController extends Controller
{
    /**
     * Menampilkan katalog produk khusus customer (hanya melihat produk tersedia).
     */
    public function catalog(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $categoryId = $request->input('category');

        $categories = Category::orderBy('name')->get();

        $products = Product::with('category')
            ->where('is_available', 1)
            ->where('stock', '>', 0)
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when(!empty($categoryId), function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->orderBy('name')
            ->get();

        return view('customer.catalog', compact('products', 'categories', 'search', 'categoryId'));
    }

    /**
     * Menampilkan daftar utang dan riwayat pembayaran/cicilan milik user yang sedang login.
     */
    public function myDebts()
    {
        $user = Auth::user();

        $debts = Debt::with(['order.orderItems.product', 'payments'])
            ->where('customer_id', $user->id)
            ->latest()
            ->get();

        $totalInitialDebt = $debts->sum('total_debt');
        $totalRemainingDebt = $debts->sum(function ($debt) {
            return max(0, (float) $debt->remaining_debt);
        });
        $totalPaidDebt = max(0, $totalInitialDebt - $totalRemainingDebt);

        return view('customer.debts', compact(
            'debts',
            'totalInitialDebt',
            'totalRemainingDebt',
            'totalPaidDebt'
        ));
    }

    /**
     * Menampilkan halaman profil & pengaturan akun customer.
     */
    public function account()
    {
        $user = Auth::user();
        $buyerLevel = (int) ($user->buyer_level ?? 1);

        $levelLabels = [
            1 => 'Level 1 - Dasar',
            2 => 'Level 2 - Reguler',
            3 => 'Level 3 - Prioritas',
        ];

        $levelLabel = $levelLabels[$buyerLevel] ?? ('Level ' . $buyerLevel);

        return view('customer.account', compact('user', 'buyerLevel', 'levelLabel'));
    }

    /**
     * Memperbarui nama/username dan nomor HP customer (email tidak dapat diubah).
     */
    public function updateProfile(Request $request)
    {

        $user = User::findOrFail(Auth::id());

        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:25'],
        ], [
            'name.required' => 'Nama / username wajib diisi.',
            'name.max'      => 'Nama / username maksimal 255 karakter.',
            'phone.max'     => 'Nomor HP maksimal 25 karakter.',
        ]);


        $user->update([
            'name'  => trim($validated['name']),
            'phone' => $validated['phone'] !== null && trim($validated['phone']) !== ''
                ? trim($validated['phone'])
                : null,
        ]);

        if (class_exists(ActivityLogger::class)) {
            ActivityLogger::record(
                module: 'customer',
                action: 'update_profile',
                description: 'Customer memperbarui profil akun: ' . $user->name,
                customerName: $user->name,
                targetId: (string) $user->id,
                explicitActor: $user
            );
        }

        return redirect()
            ->route('customer.account')
            ->with('success', 'Profil akun berhasil diperbarui.');
    }

    /**
     * Memperbarui password akun customer.
     */
    public function updatePassword(Request $request)
    {
        $user = User::findOrFail(Auth::id());

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => [
                'required',
                'string',
                'confirmed',
                Password::min(6)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required'         => 'Password baru wajib diisi.',
            'password.confirmed'        => 'Konfirmasi password baru tidak cocok.',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()
                ->withErrors(['current_password' => 'Password saat ini tidak sesuai.'])
                ->withInput();
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        if (class_exists(ActivityLogger::class)) {
            ActivityLogger::record(
                module: 'customer',
                action: 'update_password',
                description: 'Customer memperbarui password akun: ' . $user->name,
                customerName: $user->name,
                targetId: (string) $user->id,
                explicitActor: $user
            );
        }

        return redirect()
            ->route('customer.account')
            ->with('success', 'Password akun berhasil diperbarui.');
    }
}