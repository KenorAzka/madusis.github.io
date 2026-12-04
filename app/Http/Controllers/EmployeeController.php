<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:owner']);
    }

    public function index()
    {
        $employees = User::whereIn('role', ['admin', 'cashier'])->latest()->get();
        return view('owner.employees.index', compact('employees'));
    }

    public function create()
    {
        $employees = User::whereIn('role', ['admin', 'cashier'])->latest()->get();
        return view('owner.employees.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,cashier',
        ]);

        $employee = User::create([
            'id'       => 'usr-' . Str::random(10),
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        ActivityLogger::record(
            module: 'employee',
            action: 'created',
            description: 'Menambahkan karyawan baru "' . $employee->name . '" (' . $employee->email . ') dengan role ' . strtoupper((string) $employee->role),
            targetId: (string) $employee->id,
            meta: [
                'employee_name'  => $employee->name,
                'employee_email' => $employee->email,
                'employee_role'  => $employee->role,
            ]
        );

        return redirect()->route('owner.employees.index')->with('success', 'Karyawan baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $employee = User::findOrFail($id);

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $employee->id . ',id'],
            'role'     => ['required', 'in:admin,cashier'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $data = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'role'  => $validated['role'],
        ];

        $passwordChanged = !empty($validated['password']);
        if ($passwordChanged) {
            $data['password'] = Hash::make($validated['password']);
        }

        $employee->update($data);

        ActivityLogger::record(
            module: 'employee',
            action: 'updated',
            description: 'Memperbarui data karyawan "' . $employee->name . '" (role: ' . strtoupper((string) $employee->role) . ($passwordChanged ? ', password diperbarui' : '') . ')',
            targetId: (string) $employee->id,
            meta: [
                'employee_name'    => $employee->name,
                'employee_email'   => $employee->email,
                'employee_role'    => $employee->role,
                'password_changed' => $passwordChanged,
            ]
        );

        return redirect()
            ->route('owner.employees.index')
            ->with('success', 'Data akun dan kredensial karyawan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $employee = User::findOrFail($id);
        $empName = $employee->name;
        $empEmail = $employee->email;
        $empRole = $employee->role;
        $empId = (string) $employee->id;

        $employee->delete();

        ActivityLogger::record(
            module: 'employee',
            action: 'deleted',
            description: 'Menghapus akun karyawan "' . $empName . '" (' . $empEmail . ', role: ' . strtoupper((string) $empRole) . ')',
            targetId: $empId,
            meta: [
                'employee_name'  => $empName,
                'employee_email' => $empEmail,
                'employee_role'  => $empRole,
            ]
        );

        return redirect()->route('owner.employees.index')->with('success', 'Karyawan berhasil dihapus.');
    }
}