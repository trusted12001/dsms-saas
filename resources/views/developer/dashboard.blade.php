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
@include('developer.sidebar')
@endsection
@section('workspace-header')
@include('developer.header')
@endsection
@section('workspace-content')
<section><h1 class="text-xl font-bold sm:text-2xl">Developer Control Centre</h1><p class="mt-1 text-slate-600">Manage and maintain this DSMS installation.</p></section>
<section class="grid grid-cols-2 gap-2 xl:grid-cols-4" aria-label="Installation status">
    @foreach($metrics as [$label,$value,$detail,$name])
        <article class="panel"><div class="flex items-center gap-2"><span class="grid size-8 shrink-0 place-items-center rounded-lg brand-soft brand-text [&>svg]:size-4" aria-hidden="true">{!! $icon($name) !!}</span><h2 class="text-xs font-medium text-slate-600">{{ $label }}</h2></div><p class="mt-2 break-words text-lg font-bold">{{ $value }}</p><p class="mt-1 text-xs text-slate-500">{{ $detail }}</p></article>
    @endforeach
</section>
<section id="workspace-access" class="scroll-mt-20"><h2 class="mb-2 font-bold">Workspace access</h2><div class="grid gap-2 sm:grid-cols-3">
    @foreach([['Business','School operations','briefcase-business','business']] as [$label,$description,$name,$key])
        @can('workspace.'.$key.'.access')<a href="{{ route($key.'.home') }}" class="panel block hover:shadow-sm"><span class="brand-text" aria-hidden="true">{!! $icon($name) !!}</span><h3 class="mt-2 font-bold">{{ $label }}</h3><p class="text-xs text-slate-500">{{ $description }}</p><p class="mt-2 text-xs font-semibold brand-text">Open workspace →</p></a>@endcan
    @endforeach
    <article class="panel"><h3 class="font-bold">Role testing</h3>
        @if(\App\Auth\EffectiveRole::enabled())
        <form method="POST" action="{{ route('developer.testing.start') }}" class="mt-2 space-y-2">@csrf
            <label for="testing-role" class="block text-xs">Effective business role</label>
            <select id="testing-role" name="role" class="w-full rounded border border-slate-300 p-2">@foreach(['business-owner'=>'Business Owner','manager'=>'Manager','sales'=>'Sales','accounts'=>'Accounts'] as $value=>$label)<option value="{{ $value }}">{{ $label }}</option>@endforeach</select>
            <button class="rounded brand-fill px-3 py-2 text-white">Start role testing</button>
        </form>
        @else<p class="text-xs text-slate-500">Disabled outside local testing.</p>@endif
    </article>
</div></section>
<section class="grid gap-3 lg:grid-cols-[1.5fr_1fr]">
    <article id="system-information" class="panel scroll-mt-20"><h2 class="font-bold">System information</h2><dl class="mt-2 divide-y divide-slate-100">@foreach(['Laravel framework'=>$framework,'PHP runtime'=>$phpVersion,'Permission engine'=>$permissionVersion,'Application environment'=>$environment] as $label=>$value)<div class="flex flex-wrap justify-between gap-2 py-2"><dt class="text-slate-600">{{ $label }}</dt><dd class="font-medium">{{ $value }}</dd></div>@endforeach</dl></article>
    <article class="panel"><h2 class="font-bold">Quick actions</h2><div class="mt-2 space-y-2"><a href="{{ route('developer.organization') }}" class="block rounded brand-soft px-3 py-2 brand-text">Configure organization →</a><a href="{{ route('developer.organization', ['tab'=>'branding']) }}" class="block rounded brand-soft px-3 py-2 brand-text">Manage branding →</a><a href="{{ route('developer.users.create', ['role'=>'business-owner']) }}" class="block rounded brand-soft px-3 py-2 brand-text">Provision Business Owner →</a><a href="#system-information" class="block rounded brand-soft px-3 py-2 brand-text">View system diagnostics →</a></div></article>
</section>
<footer class="text-center text-xs text-slate-500">DSMS · Developer workspace · {{ ucfirst($environment) }} environment</footer>
@endsection
