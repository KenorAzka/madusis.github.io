<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CustomerManagementController extends Controller
{
    private function ensureStaffAccess(): void
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $role = $user?->role;

        if (!$role || $role === 'customer') {
            abort(403, 'Akses ditolak. Fitur Kelola Customer hanya untuk owner, admin, dan kasir.');
        }
    }

    public function index(Request $request)
    {
        $this->ensureStaffAccess();

        $search = trim((string) $request->input('search', ''));
        $levelFilter = trim((string) $request->input('level', ''));
        $debtFilter = trim((string) $request->input('debt_status', ''));

        $baseQuery = User::where('role', 'customer')
            ->withCount([
                'orders as valid_orders_count' => function ($q) {
                    $q->where('status', '!=', 'cancelled');
                },
            ])
            ->withSum([
                'orders as non_debt_spent' => function ($q) {
                    $q->where('status', '!=', 'cancelled')
                      ->where('payment_method', '!=', 'debt');
                },
            ], 'total_amount')
            ->withSum([
                'orders as debt_dp_spent' => function ($q) {
                    $q->where('status', '!=', 'cancelled')
                      ->where('payment_method', 'debt');
                },
            ], 'paid_amount');

        $allCustomers = (clone $baseQuery)->latest()->get();

        $activeDebts = Debt::with('order:id,user_id')
            ->where('status', '!=', 'paid')
            ->where('remaining_debt', '>', 0)
            ->get();

        $debtByCustomer = [];
        foreach ($activeDebts as $debt) {
            $custId = $debt->customer_id ?: ($debt->order->user_id ?? null);
            if ($custId) {
                $debtByCustomer[$custId] = ($debtByCustomer[$custId] ?? 0.0) + (float) $debt->remaining_debt;
            }
        }

        $enrichCustomer = function ($cust) use ($debtByCustomer) {
            $orderCount = (int) ($cust->valid_orders_count ?? 0);
            $paidSpent = (float) ($cust->non_debt_spent ?? 0) + (float) ($cust->debt_dp_spent ?? 0);
            $activeDebt = (float) ($debtByCustomer[$cust->id] ?? 0);
            $computedLevel = ($orderCount >= 5 || $paidSpent >= 200000) ? 2 : 1;

            $cust->computed_orders_count = $orderCount;
            $cust->computed_paid_spent = $paidSpent;
            $cust->computed_active_debt = $activeDebt;
            $cust->computed_level = $computedLevel;
            $cust->computed_can_debt = $computedLevel >= 2;

            return $cust;
        };

        $enrichedAll = $allCustomers->map($enrichCustomer);

        $totalCustomers = $enrichedAll->count();
        $levelTwoCount = $enrichedAll->where('computed_level', 2)->count();
        $levelTwoShare = $totalCustomers > 0 ? round(($levelTwoCount / $totalCustomers) * 100, 1) : 0;
        $activeDebtCustomersCount = $enrichedAll->filter(fn($c) => $c->computed_active_debt > 0)->count();
        $totalActiveCustomerDebt = (float) $enrichedAll->sum('computed_active_debt');
        $totalCustomerRevenue = (float) $enrichedAll->sum('computed_paid_spent');

        $filteredQuery = clone $baseQuery;
        if ($search !== '') {
            $like = '%' . $search . '%';
            $filteredQuery->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhere('email', 'like', $like)
                  ->orWhere('phone', 'like', $like)
                  ->orWhere('id', 'like', $like);
            });
        }

        $customers = $filteredQuery
            ->latest()
            ->get()
            ->map($enrichCustomer)
            ->filter(function ($cust) use ($levelFilter, $debtFilter) {
                if ($levelFilter !== '' && (string) $cust->computed_level !== $levelFilter) {
                    return false;
                }
                if ($debtFilter === 'has_debt' && $cust->computed_active_debt <= 0) {
                    return false;
                }
                if ($debtFilter === 'no_debt' && $cust->computed_active_debt > 0) {
                    return false;
                }
                return true;
            })
            ->values();

        return view('customer-management.index', compact(
            'customers',
            'search',
            'levelFilter',
            'debtFilter',
            'totalCustomers',
            'levelTwoCount',
            'levelTwoShare',
            'activeDebtCustomersCount',
            'totalActiveCustomerDebt',
            'totalCustomerRevenue'
        ));
    }

    public function store(Request $request)
    {
        $this->ensureStaffAccess();

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:120'],
            'email'    => ['nullable', 'email', 'max:150', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:6'],
        ], [
            'name.required' => 'Nama pelanggan wajib diisi.',
            'email.email'   => 'Format email pelanggan tidak valid.',
            'email.unique'  => 'Email tersebut sudah terdaftar.',
            'password.min'  => 'Password minimal 6 karakter.',
        ]);

        $email = !empty($validated['email'])
            ? strtolower(trim($validated['email']))
            : 'cust.' . Str::lower(Str::random(8)) . '@madusis.local';

        $plainPassword = !empty($validated['password'])
            ? $validated['password']
            : Str::random(12);

        $customer = User::create([
            'id'                => 'usr-' . Str::random(10),
            'name'              => trim($validated['name']),
            'email'             => $email,
            'phone'             => !empty($validated['phone']) ? trim($validated['phone']) : null,
            'password'          => $plainPassword,
            'role'              => 'customer',
            'buyer_level'       => 1,
            'is_debt_allowed'   => false,
            'email_verified_at' => now(),
        ]);

        ActivityLogger::record(
            module: 'customer',
            action: 'created',
            description: 'Menambahkan customer baru "' . $customer->name . '" (email: ' . $customer->email . ', no. HP: ' . ($customer->phone ?: '-') . ')',
            customerName: $customer->name,
            targetId: (string) $customer->id,
            meta: [
                'customer_id'    => (string) $customer->id,
                'customer_name'  => $customer->name,
                'customer_email' => $customer->email,
                'customer_phone' => $customer->phone,
            ]
        );

        return redirect()
            ->route('customer-management.index')
            ->with('success', 'Data pelanggan "' . trim($validated['name']) . '" berhasil ditambahkan.');
    }

    public function update(Request $request, string $id)
    {
        $this->ensureStaffAccess();

        $customer = User::where('role', 'customer')->findOrFail($id);

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:120'],
            'email'    => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($customer->id, 'id')],
            'phone'    => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:6'],
        ], [
            'name.required'  => 'Nama pelanggan wajib diisi.',
            'email.required' => 'Email pelanggan wajib diisi.',
            'email.email'    => 'Format email pelanggan tidak valid.',
            'email.unique'   => 'Email sudah digunakan oleh akun lain.',
            'password.min'   => 'Password baru minimal 6 karakter.',
        ]);

        $updateData = [
            'name'  => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => !empty($validated['phone']) ? trim($validated['phone']) : null,
        ];

        $passwordChanged = !empty($validated['password']);
        if ($passwordChanged) {
            $updateData['password'] = $validated['password'];
        }

        $customer->update($updateData);

        ActivityLogger::record(
            module: 'customer',
            action: 'updated',
            description: 'Mengubah data customer "' . $customer->name . '" (email: ' . $customer->email . ', no. HP: ' . ($customer->phone ?: '-') . ($passwordChanged ? ', password diperbarui' : '') . ')',
            customerName: $customer->name,
            targetId: (string) $customer->id,
            meta: [
                'customer_id'      => (string) $customer->id,
                'customer_name'    => $customer->name,
                'customer_email'   => $customer->email,
                'customer_phone'   => $customer->phone,
                'password_changed' => $passwordChanged,
            ]
        );

        return redirect()
            ->route('customer-management.index')
            ->with('success', 'Data pelanggan "' . $customer->name . '" berhasil diperbarui.');
    }
        public function destroy(string $id)
    {
        $this->ensureStaffAccess();

        $customer = User::where('role', 'customer')->findOrFail($id);

        $hasActiveDebt = Debt::where('status', '!=', 'paid')
            ->where('remaining_debt', '>', 0)
            ->where(function ($q) use ($customer) {
                $q->where('customer_id', $customer->id)
                  ->orWhereHas('order', function ($oq) use ($customer) {
                      $oq->where('user_id', $customer->id);
                  });
            })
            ->exists();

        if ($hasActiveDebt) {
            return redirect()
                ->route('customer-management.index')
                ->withErrors(['msg' => 'Pelanggan "' . $customer->name . '" tidak dapat dihapus karena masih memiliki sisa utang aktif.']);
        }

        $custId = (string) $customer->id;
        $custName = $customer->name;
        $custEmail = $customer->email;
        $custPhone = $customer->phone;

        try {
            $customer->delete();

            ActivityLogger::record(
                module: 'customer',
                action: 'deleted',
                description: 'Menghapus data customer "' . $custName . '" (email: ' . ($custEmail ?: '-') . ', no. HP: ' . ($custPhone ?: '-') . ')',
                customerName: $custName,
                targetId: $custId,
                meta: [
                    'customer_id'    => $custId,
                    'customer_name'  => $custName,
                    'customer_email' => $custEmail,
                    'customer_phone' => $custPhone,
                ]
            );

            return redirect()
                ->route('customer-management.index')
                ->with('success', 'Data pelanggan "' . $custName . '" berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()
                ->route('customer-management.index')
                ->withErrors(['msg' => 'Gagal menghapus pelanggan "' . $custName . '" karena masih terkait dengan riwayat transaksi.']);
        }
    }
}