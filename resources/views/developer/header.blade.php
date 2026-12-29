@php
    $icon = static function (string $name): string {
        $path = base_path('node_modules/lucide-static/icons/'.$name.'.svg');
        return is_file($path) ? file_get_contents($path) : '';
    };
    $groups = ['Control centre' => ['Overview'=>'layout-dashboard','Organization'=>'building-2','Branding & themes'=>'palette','User administration'=>'users','Workspace access'=>'layers'], 'System & support'=>['Support centre'=>'headset','System diagnostics'=>'activity','Audit logs'=>'file-text']];
@endphp
<header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-slate-200 bg-white px-3 sm:px-5">
    <button type="button" @click="if (window.innerWidth >= 1024) { collapsed=!collapsed } else { drawer=!drawer }" aria-controls="sidebar" :aria-expanded="window.innerWidth >= 1024 ? !collapsed : drawer" aria-label="Toggle navigation" class="rounded p-2 hover:bg-slate-100">{!! $icon('menu') !!}</button>
    <span class="font-medium text-slate-600">Developer / {{ request()->routeIs('developer.home') ? 'Overview' : (request()->routeIs('developer.users.*') ? 'User administration' : 'Organization settings') }}</span><span class="ml-auto hidden rounded-full brand-soft px-2 py-1 text-xs font-medium brand-text sm:inline">{{ ucfirst(app()->environment()) }} environment</span>
    <form method="POST" action="{{ route('logout') }}" class="ml-auto sm:ml-0">@csrf<button type="submit" class="rounded-lg border border-slate-300 px-3 py-2">Sign out</button></form>
</header>
