@php
    $icon = static function (string $name): string {
        $path = base_path('node_modules/lucide-static/icons/'.$name.'.svg');
        return is_file($path) ? file_get_contents($path) : '';
    };
@endphp
<header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-slate-200 bg-white px-3 sm:px-5">
    <button type="button" @click="if (window.innerWidth >= 1024) { collapsed=!collapsed } else { drawer=!drawer }" aria-controls="sidebar" :aria-expanded="window.innerWidth >= 1024 ? !collapsed : drawer" aria-label="Toggle navigation" class="rounded p-2 hover:bg-slate-100">{!! $icon('menu') !!}</button>
    <span class="font-medium text-slate-600">Business / {{ match(true) { request()->routeIs('business.users.*') => 'User administration', request()->routeIs('business.roles') => 'Roles & permissions', request()->routeIs('business.audit') => 'Audit history', request()->routeIs('business.administration') => 'Administration', request()->routeIs('business.branches.*') => 'Branch Management', request()->routeIs('business.packages.*') => 'Training Packages', default => 'Dashboard' } }}</span>
    @php($availableBranches = \App\Support\Branches::available(auth()->user())->get())
    @php($workingBranch = \App\Support\Branches::current(auth()->user()))
    <form method="POST" action="{{ route('business.branch.select') }}" class="ml-auto flex items-center gap-1">@csrf
        <select name="branch_id" aria-label="Working branch" class="max-w-32 rounded border border-slate-300 p-1 text-xs" onchange="this.form.submit()" @disabled($availableBranches->isEmpty())>
            <option value="" disabled @selected(!$workingBranch)>{{ $availableBranches->isEmpty() ? 'No assigned branch' : 'Select branch' }}</option>
            @foreach($availableBranches as $b)<option value="{{ $b->id }}" @selected($workingBranch === (int)$b->id)>{{ $b->name }}</option>@endforeach
        </select><noscript><button>Apply</button></noscript>
    </form>
    <form method="POST" action="{{ route('logout') }}" class="ml-auto">@csrf<button type="submit" class="rounded-lg border border-slate-300 px-3 py-2">Sign out</button></form>
</header>

@if($testingRole = \App\Auth\EffectiveRole::selected(auth()->user()))
<div class="sticky top-14 z-10 flex flex-wrap items-center justify-between gap-2 border-b border-amber-300 bg-amber-50 px-4 py-2 text-sm text-amber-900" role="status">
    <span><strong>Developer Testing Mode</strong> · Operating as {{ str($testingRole->value)->replace('-', ' ')->title() }} · Branch scope: local test selection</span>
    <form method="POST" action="{{ route('developer.testing.stop') }}">@csrf<button class="rounded border border-amber-700 px-3 py-1 font-semibold">Return to Developer</button></form>
</div>
@endif
