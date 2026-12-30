@php
    $icon = static function (string $name): string {
        $path = base_path('node_modules/lucide-static/icons/'.$name.'.svg');
        return is_file($path) ? file_get_contents($path) : '';
    };
    $section = match(true) { request()->routeIs('super-admin.users.*') => 'User administration', request()->routeIs('super-admin.roles') => 'Roles & permissions', request()->routeIs('super-admin.audit') => 'Audit history', default => 'Overview' };
@endphp
<header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-slate-200 bg-white px-3 sm:px-5">
    <button type="button" @click="if (window.innerWidth >= 1024) { collapsed=!collapsed } else { drawer=!drawer }" aria-controls="sidebar" :aria-expanded="window.innerWidth >= 1024 ? !collapsed : drawer" aria-label="Toggle navigation" class="rounded p-2 hover:bg-slate-100">{!! $icon('menu') !!}</button>
    <span class="font-medium text-slate-600">Super Admin / {{ $section }}</span>
    <form method="POST" action="{{ route('logout') }}" class="ml-auto">@csrf<button type="submit" class="rounded-lg border border-slate-300 px-3 py-2">Sign out</button></form>
</header>
