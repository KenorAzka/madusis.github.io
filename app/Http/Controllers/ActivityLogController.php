<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['owner', 'admin'], true)) {
            abort(403, 'Akses ditolak. Log aktivitas sistem hanya untuk Owner dan Admin.');
        }

        $module = trim((string) $request->input('module', ''));
        $search = trim((string) $request->input('search', ''));
        $date = trim((string) $request->input('date', ''));

        $query = ActivityLog::query();

        if ($module !== '') {
            $query->where('module', $module);
        }

        if ($date !== '') {
            $query->whereDate('created_at', $date);
        }

        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('actor_name', 'like', $like)
                  ->orWhere('customer_name', 'like', $like)
                  ->orWhere('description', 'like', $like)
                  ->orWhere('action', 'like', $like);
            });
        }

        $logs = $query->latest()->paginate(25)->withQueryString();

        $totalLogsCount = ActivityLog::count();
        $todayLogsCount = ActivityLog::whereDate('created_at', now()->toDateString())->count();
        $debtLogsCount = ActivityLog::where('module', 'debt')->count();
        $authLogsCount = ActivityLog::where('module', 'auth')->count();

        return view('activity-logs.index', compact(
            'logs',
            'module',
            'search',
            'date',
            'totalLogsCount',
            'todayLogsCount',
            'debtLogsCount',
            'authLogsCount'
        ));
    }
}