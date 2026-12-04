<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/cashier';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function authenticated(Request $request, $user)
    {
        ActivityLogger::record(
            module: 'auth',
            action: 'login',
            description: 'Pengguna ' . $user->name . ' (' . strtoupper((string) $user->role) . ') berhasil login ke sistem',
            customerName: $user->role === 'customer' ? $user->name : null,
            targetId: (string) $user->id,
            explicitActor: $user
        );

        if ($user->role === 'customer') {
            return redirect()->route('customer.catalog');
        }
        if ($user->role === 'owner') {
            return redirect()->route('owner.dashboard');
        }
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('cashier.index');
    }

    public function logout(Request $request)
    {
        /** @var \App\Models\User|null $currentUser */
        $currentUser = $this->guard()->user();

        if ($currentUser) {
            ActivityLogger::record(
                module: 'auth',
                action: 'logout',
                description: 'Pengguna ' . $currentUser->name . ' (' . strtoupper((string) $currentUser->role) . ') logout dari sistem',
                customerName: $currentUser->role === 'customer' ? $currentUser->name : null,
                targetId: (string) $currentUser->id,
                explicitActor: $currentUser
            );
        }

        $this->guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($response = $this->loggedOut($request)) {
            return $response;
        }

        return $request->wantsJson()
            ? response()->json([], 204)
            : redirect('/');
    }
}