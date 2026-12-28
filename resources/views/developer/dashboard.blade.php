@extends('layouts.app')
@section('title', 'DSMS | Developer Control Centre')
@php
    $icon = static function (string $name): string {
        $path = base_path('node_modules/lucide-static/icons/'.$name.'.svg');
        return is_file($path) ? file_get_contents($path) : '';
    };
    $groups = ['Control centre' => ['Overview'=>'layout-dashboard','Organization'=>'building-2','Branding & themes'=>'palette','User administration'=>'users','Workspace access'=>'layers'], 'System & support'=>['Support centre'=>'headset','System diagnostics'=>'activity','Audit logs'=>'file-text']];
    $metrics = [['Application','DSMS V2.0','Application family','code'], ['Database',$connected ? 'Connected' : 'Unavailable',strtoupper($driver).' · request-time check','database'], ['Active theme',$theme,'Installation configuration','palette'], ['User accounts',$accounts ?? 'Unavailable','All account statuses','users']];
@endphp
@section('workspace-sidebar')
<aside id="sidebar" :class="[drawer ? 'translate-x-0' : '-translate-x-full lg:translate-x-0', collapsed ? 'lg:w-16' : 'lg:w-56']" class="sidebar fixed inset-y-0 left-0 z-40 flex w-56 shrink-0 flex-col overflow-y-auto text-slate-300 transition-transform lg:sticky lg:top-0 lg:h-dvh">
    <div class="flex items-center gap-3 px-3 py-4"><span class="grid size-10 shrink-0 place-items-center rounded-xl brand-fill text-white" aria-hidden="true">{!! $icon('code') !!}</span><div :class="collapsed && !drawer ? 'lg:hidden' : ''"><p class="text-lg font-bold text-white">DSMS</p><p class="text-xs">Developer Console</p></div><button type="button" @click="drawer=false" class="ml-auto lg:hidden" aria-label="Close navigation">✕</button></div>
    <nav class="flex-1 space-y-4 px-2" aria-label="Developer navigation">
        @foreach($groups as $group => $items)
            <div><p :class="collapsed && !drawer ? 'lg:hidden' : ''" class="mb-1 px-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ $group }}</p>
            @foreach($items as $label => $name)
                @php($target = match($label) {'Overview'=>route('developer.home'), 'Workspace access'=>'#workspace-access', 'System diagnostics'=>'#system-information', default=>null})
                @if($target)
                    <a href="{{ $target }}" @click="drawer=false" title="{{ $label }}" aria-label="{{ $label }}" @if($label==='Overview') aria-current="page" @endif class="nav-item {{ $label==='Overview' ? 'nav-active' : '' }}"><span class="ico [&>svg]:size-full" aria-hidden="true">{!! $icon($name) !!}</span><span :class="collapsed && !drawer ? 'lg:hidden' : ''">{{ $label }}</span></a>
                @else
                    <div class="nav-item opacity-70" title="{{ $label }} — planned"><span class="ico [&>svg]:size-full" aria-hidden="true">{!! $icon($name) !!}</span><span :class="collapsed && !drawer ? 'lg:hidden' : ''">{{ $label }} <small class="block text-[10px]">Planned</small></span></div>
                @endif
            @endforeach</div>
        @endforeach
    </nav>
    <div class="mt-4 border-t border-white/10 p-3"><p class="font-semibold text-white" :class="collapsed && !drawer ? 'lg:hidden' : ''">{{ auth()->user()->name }}</p><p class="text-xs" :class="collapsed && !drawer ? 'lg:hidden' : ''">Developer · System authority</p></div>
</aside>
@endsection
@section('workspace-header')
<header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-slate-200 bg-white px-3 sm:px-5">
    <button type="button" @click="if (window.innerWidth >= 1024) { collapsed=!collapsed } else { drawer=!drawer }" aria-controls="sidebar" :aria-expanded="window.innerWidth >= 1024 ? !collapsed : drawer" aria-label="Toggle navigation" class="rounded p-2 hover:bg-slate-100">{!! $icon('menu') !!}</button>
    <span class="font-medium text-slate-600">Developer / Overview</span><span class="ml-auto hidden rounded-full brand-soft px-2 py-1 text-xs font-medium brand-text sm:inline">{{ ucfirst($environment) }} environment</span>
    <form method="POST" action="{{ route('logout') }}" class="ml-auto sm:ml-0">@csrf<button type="submit" class="rounded-lg border border-slate-300 px-3 py-2">Sign out</button></form>
</header>
@endsection
@section('workspace-content')
<section><h1 class="text-xl font-bold sm:text-2xl">Developer Control Centre</h1><p class="mt-1 text-slate-600">Manage and maintain this DSMS installation.</p></section>
<section class="grid grid-cols-2 gap-2 xl:grid-cols-4" aria-label="Installation status">
    @foreach($metrics as [$label,$value,$detail,$name])
        <article class="panel"><div class="flex items-center gap-2"><span class="grid size-8 shrink-0 place-items-center rounded-lg brand-soft brand-text [&>svg]:size-4" aria-hidden="true">{!! $icon($name) !!}</span><h2 class="text-xs font-medium text-slate-600">{{ $label }}</h2></div><p class="mt-2 break-words text-lg font-bold">{{ $value }}</p><p class="mt-1 text-xs text-slate-500">{{ $detail }}</p></article>
    @endforeach
</section>
<section id="workspace-access" class="scroll-mt-20"><h2 class="mb-2 font-bold">Workspace access</h2><div class="grid gap-2 sm:grid-cols-3">
    @foreach([['Super Admin','Manage local users','shield-check','super-admin'],['Business','School operations','briefcase-business','business']] as [$label,$description,$name,$key])
        @can('workspace.'.$key.'.access')<a href="{{ route($key.'.home') }}" class="panel block hover:shadow-sm"><span class="brand-text" aria-hidden="true">{!! $icon($name) !!}</span><h3 class="mt-2 font-bold">{{ $label }}</h3><p class="text-xs text-slate-500">{{ $description }}</p><p class="mt-2 text-xs font-semibold brand-text">Open workspace →</p></a>@endcan
    @endforeach
    <article class="panel"><span class="brand-text" aria-hidden="true">{!! $icon('eye') !!}</span><h3 class="mt-2 font-bold">Role Preview</h3><p class="text-xs text-slate-500">Test role experience</p><p class="mt-2 text-xs text-slate-600">Planned feature</p></article>
</div></section>
<section class="grid gap-3 lg:grid-cols-[1.5fr_1fr]">
    <article id="system-information" class="panel scroll-mt-20"><h2 class="font-bold">System information</h2><dl class="mt-2 divide-y divide-slate-100">@foreach(['Laravel framework'=>$framework,'PHP runtime'=>$phpVersion,'Permission engine'=>$permissionVersion,'Application environment'=>$environment] as $label=>$value)<div class="flex flex-wrap justify-between gap-2 py-2"><dt class="text-slate-600">{{ $label }}</dt><dd class="font-medium">{{ $value }}</dd></div>@endforeach</dl></article>
    <article class="panel"><h2 class="font-bold">Quick actions</h2><div class="mt-2 space-y-2">@foreach(['Configure organization','Manage branding','Provision Super Admin'] as $label)<div class="flex justify-between gap-2 rounded bg-slate-50 px-3 py-2 text-slate-600"><span>{{ $label }}</span><span class="text-xs">Planned</span></div>@endforeach<a href="#system-information" class="block rounded brand-soft px-3 py-2 brand-text">View system diagnostics →</a></div></article>
</section>
<footer class="text-center text-xs text-slate-500">DSMS · Developer workspace · {{ ucfirst($environment) }} environment</footer>
@endsection
