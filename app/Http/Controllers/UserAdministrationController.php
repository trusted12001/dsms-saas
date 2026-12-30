<?php

namespace App\Http\Controllers;

use App\Auth\EffectiveRole;
use App\Auth\Role;
use App\Auth\PasswordPolicy;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserAdministrationController
{
    private function roles(Role $actor): array
    {
        return array_values(array_filter(Role::cases(), fn ($role) => $role !== Role::Developer && ($actor === Role::Developer || $role !== Role::BusinessOwner)));
    }

    private function actor(Request $request): Role
    {
        $role = EffectiveRole::role($request->user());
        abort_unless(in_array($role, [Role::Developer, Role::BusinessOwner], true), 403);
        abort_unless($role !== Role::BusinessOwner || $request->user()->can('roles.business.assign'), 403);
        return $role;
    }

    private function manageable(User $user, Role $actor): bool
    {
        $roles = $user->roles;
        if ($actor === Role::Developer && $roles->isEmpty() && ! $user->is_active && ! $user->permissions()->exists()
            && DB::table('retired_super_admin_accounts')->where('user_id',$user->id)->exists()) return true;
        return $roles->count() === 1 && $roles->first()->guard_name === 'web' && in_array(Role::tryFrom($roles->first()->name), $this->roles($actor), true) && ! $user->permissions()->exists();
    }

    public function index(Request $request)
    {
        $actor = $this->actor($request);
        $roles = $this->roles($actor);
        $base = User::query()->with('roles');
        if ($actor === Role::BusinessOwner) {
            $base->whereHas('roles', fn ($q) => $q->whereIn('name', array_column($roles, 'value')))->whereDoesntHave('roles', fn ($q) => $q->whereNotIn('name', array_column($roles, 'value')));
        }
        $counts = ['Total accounts'=>(clone $base)->count(), 'Active accounts'=>(clone $base)->where('is_active', true)->count(), 'Inactive accounts'=>(clone $base)->where('is_active', false)->count(), 'Business Owners'=>(clone $base)->whereHas('roles', fn ($q) => $q->where('name', 'business-owner'))->count()];
        $filters = $request->validate(['q'=>['nullable','string','max:100'], 'role'=>['nullable',Rule::in(array_column(Role::cases(),'value'))], 'status'=>['nullable',Rule::in(['active','inactive'])]]);
        if (($q = trim($filters['q'] ?? '')) !== '') {
            $pattern = '%'.mb_strtolower($q).'%';
            $base->where(fn ($b) => $b->whereRaw('LOWER(name) LIKE ?', [$pattern])->orWhereRaw('LOWER(email) LIKE ?', [$pattern]));
        }
        if ($role = $filters['role'] ?? null) $base->whereHas('roles', fn ($b) => $b->where('name',$role));
        if ($status = $filters['status'] ?? null) $base->where('is_active', $status === 'active');
        $users = $base->orderBy('name')->orderBy('id')->paginate(20)->withQueryString();
        $editable = $users->getCollection()->filter(fn ($u) => $u->id !== $request->user()->id && $this->manageable($u,$actor))->pluck('id')->all();
        return view('users.index', compact('users','roles','counts','editable','actor'));
    }

    public function create(Request $request)
    {
        $actor = $this->actor($request);
        return view('users.form', ['actor'=>$actor,'roles'=>$this->roles($actor),'account'=>null]);
    }

    public function edit(Request $request, User $user)
    {
        $actor = $this->actor($request);
        abort_unless($user->id !== $request->user()->id && $this->manageable($user,$actor),403);
        return view('users.form', ['actor'=>$actor,'roles'=>$this->roles($actor),'account'=>$user]);
    }

    public function store(Request $request)
    {
        return $this->save($request, null);
    }

    public function update(Request $request, User $user)
    {
        return $this->save($request, $user);
    }

    private function save(Request $request, ?User $target)
    {
        $actor = $this->actor($request);
        if ($target) abort_unless($target->id !== $request->user()->id && $this->manageable($target,$actor),403);
        $request->merge(['email'=>Str::lower(trim((string)$request->input('email')))]);
        $requestedRole = Role::tryFrom(is_string($request->input('role')) ? $request->input('role') : '') ?? Role::Developer;
        $data = $request->validate([
            'name'=>['required','string','max:255'], 'email'=>['required','email','max:254',Rule::unique('users')->ignore($target?->id)],
            'role'=>['required',Rule::in(array_column($this->roles($actor),'value'))], 'is_active'=>['required','boolean'],
            'password'=>[$target?'nullable':'required', ...PasswordPolicy::rules($requestedRole), 'confirmed'],
        ]);
        if (strlen($data['password'] ?? '') > 72) throw ValidationException::withMessages(['password'=>'Password exceeds 72 bytes.']);
        DB::transaction(function () use ($request,$target,$data) {
            // Lock actor and target in stable order; recheck privileges inside the transaction.
            $locked = User::whereIn('id',array_filter([$request->user()->id,$target?->id]))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $operator = $locked[$request->user()->id];
            $actor = EffectiveRole::role($operator);
            abort_unless(in_array($actor,[Role::Developer,Role::BusinessOwner],true) && in_array(Role::from($data['role']),$this->roles($actor),true) && ! $operator->must_change_password && (int)$operator->access_version === (int)$request->session()->get('access_version',0),403);
            $user = $target ? $locked[$target->id] : new User;
            if ($target) abort_unless($this->manageable($user,$actor) && $user->id !== $operator->id,403);
            $before = $target ? ['name'=>$user->name,'email'=>$user->email,'role'=>$user->roles->first()?->name,'active'=>$user->is_active] : null;
            $after = ['name'=>$data['name'],'email'=>$data['email'],'role'=>$data['role'],'active'=>(bool)$data['is_active']];
            $reset = !empty($data['password']);
            if ($target && $before['role'] === null && ! $reset) throw ValidationException::withMessages(['password'=>'A new temporary password is required for a retired account.']);
            if ($target && $before['role'] !== null && PasswordPolicy::minimum(Role::from($after['role'])) > PasswordPolicy::minimum(Role::from($before['role'])) && ! $reset) {
                throw ValidationException::withMessages(['password'=>'A new temporary password is required when assigning a role with a higher password minimum.']);
            }
            if ($after['role'] === Role::BusinessOwner->value) abort_unless($operator->can('users.owner.provision'),403);
            else abort_unless($operator->can('roles.business.assign'),403);
            $revoke = $target && ($reset || $before['email'] !== $after['email'] || $before['role'] !== $after['role'] || $before['active'] !== $after['active']);
            $user->fill(['name'=>$after['name'],'email'=>$after['email']]);
            $user->is_active = $after['active'];
            if ($reset) { $user->password = $data['password']; $user->must_change_password = true; }
            if ($revoke) { $user->access_version++; $user->remember_token = null; }
            $user->save();
            $user->syncRoles([$after['role']]);
            if ($revoke && config('session.driver') === 'database') DB::connection(config('session.connection'))->table(config('session.table'))->where('user_id',$user->id)->delete();
            Audit::account($operator,$actor,$target?'account.updated':'account.created',$user,['before'=>$before,'after'=>$after,'password_reset'=>$reset,'sessions_revoked'=>(bool)$revoke]);
        });
        return redirect()->route($request->routeIs('developer.*')?'developer.users.index':'business.users.index')->with('status','Account saved.');
    }
}
