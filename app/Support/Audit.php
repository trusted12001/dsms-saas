<?php

namespace App\Support;

use App\Auth\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class Audit
{
    public static function account(User $actor, Role $role, string $action, User $subject, array $details): void
    {
        DB::table('audit_events')->insert([
            'actor_id' => $actor->id, 'actor_role' => $role->value, 'action' => $action,
            'subject_id' => $subject->id, 'details' => json_encode($details, JSON_THROW_ON_ERROR), 'created_at' => now(),
        ]);
    }
}
