<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ActivityLogger
{
    public static function record(
        string $module,
        string $action,
        string $description,
        ?string $customerName = null,
        ?string $targetId = null,
        array $meta = [],
        ?User $explicitActor = null
    ): ActivityLog {
        /** @var User|null $actor */
        $actor = $explicitActor ?? Auth::user();

        return ActivityLog::create([
            'id'            => 'act-' . Str::lower(Str::random(12)),
            'actor_id'      => $actor?->id,
            'actor_name'    => $actor?->name ?? ($customerName ?? 'Sistem'),
            'actor_role'    => $actor?->role ?? 'system',
            'customer_name' => $customerName,
            'module'        => $module,
            'action'        => $action,
            'target_id'     => $targetId,
            'description'   => $description,
            'meta'          => !empty($meta) ? $meta : null,
            'ip_address'    => request()?->ip(),
        ]);
    }
}