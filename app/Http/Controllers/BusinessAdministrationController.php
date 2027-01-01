<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Auth\PermissionCatalogue;
use App\Auth\Role as AccountRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class BusinessAdministrationController
{
    private const ROLES = ['business-owner', 'manager', 'sales', 'accounts'];
    private const ACTIONS = ['account.created', 'account.updated', 'account.password_changed', 'branch.created', 'branch.updated', 'package.created', 'package.updated'];

    private function accounts()
    {
        return User::query()->whereHas('roles', fn ($q) => $q->whereIn('name', self::ROLES)->where('guard_name', 'web'))
            ->whereDoesntHave('roles', fn ($q) => $q->whereNotIn('name', self::ROLES)->orWhere('guard_name', '!=', 'web'));
    }

    private function events()
    {
        // Fail closed: only known business events, local actors and currently business-only subjects.
        // Never return raw audit details or privileged actor identities.
        return DB::table('audit_events as e')->join('users as subject', 'subject.id', '=', 'e.subject_id')
            ->whereIn('e.actor_role', ['super-admin', ...self::ROLES])
            ->whereIn('e.action', self::ACTIONS)
            ->whereIn('e.subject_id', $this->accounts()->select('users.id'))
            ->whereIn('e.actor_id', User::query()->whereHas('roles', fn ($q) => $q->whereIn('name', ['super-admin', ...self::ROLES])->where('guard_name','web'))
                ->whereDoesntHave('roles', fn ($q) => $q->whereNotIn('name', ['super-admin', ...self::ROLES])->orWhere('guard_name','!=','web'))->select('users.id'))
            ->select('e.id', 'e.action', 'e.actor_role', 'e.created_at', 'subject.name as subject_name');
    }

    public function index()
    {
        $accounts = $this->accounts();
        $total = (clone $accounts)->count();
        $active = (clone $accounts)->where('is_active', true)->count();
        $distribution = [];
        foreach (self::ROLES as $role) {
            $distribution[$role] = (clone $accounts)->whereHas('roles', fn ($q) => $q->where('name', $role))->count();
        }
        $recent = $this->events()->orderByDesc('e.id')->limit(5)->get();
        return view('business-admin.dashboard', compact('total', 'active', 'distribution', 'recent'));
    }

    public function roles()
    {
        $roles = Role::query()->where('guard_name', 'web')->whereIn('name', self::ROLES)->with('permissions')->get()->keyBy('name');
        $permissions = collect(self::ROLES)->flatMap(fn ($role) => PermissionCatalogue::forRole(AccountRole::from($role)))->unique()->sort()->values();
        return view('business-admin.roles', ['roles' => $roles, 'permissions' => $permissions, 'businessRoles' => self::ROLES]);
    }

    public function audit(Request $request)
    {
        $filters = $request->validate(['q' => ['nullable','string','max:100'], 'action' => ['nullable', Rule::in(self::ACTIONS)]]);
        $events = $this->events();
        if ($q = trim($filters['q'] ?? '')) $events->whereRaw('LOWER(subject.name) LIKE ?', ['%'.mb_strtolower($q).'%']);
        if ($action = $filters['action'] ?? null) $events->where('e.action', $action);
        $events = $events->orderByDesc('e.id')->paginate(20)->withQueryString();
        return view('business-admin.audit', ['events' => $events, 'actions' => self::ACTIONS]);
    }
}
