<?php
namespace App\Support;

use App\Auth\EffectiveRole;
use App\Auth\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class Branches
{
    public const KEY = 'dsms.working_branch';
    public static function available(User $user)
    {
        $q = DB::table('branches')->where('is_active', true);
        if (EffectiveRole::role($user) !== Role::BusinessOwner && ! EffectiveRole::selected($user)) {
            $q->whereIn('id', DB::table('branch_user')->where('user_id', $user->id)->select('branch_id'));
        }
        return $q->orderByDesc('is_primary')->orderBy('name');
    }
    public static function current(User $user): ?int
    {
        $ids = self::available($user)->pluck('id')->map(fn ($id) => (int) $id);
        $selected = (int) session(self::KEY);
        if ($ids->contains($selected)) return $selected;
        return $ids->count() === 1 ? $ids->first() : null;
    }
    public static function requireCurrent(User $user): int
    {
        $id = self::current($user);
        abort_if($id === null, 403, 'Select an authorized active branch.');
        return $id;
    }
}
