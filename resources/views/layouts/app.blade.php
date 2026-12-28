@extends('layouts.base')

@section('page-styles')
    <style>
        .sidebar { background:linear-gradient(155deg,var(--brand-dark),var(--brand-sidebar-end)); }
        .welcome { background:linear-gradient(110deg,var(--brand-strong),var(--brand-end)); }
        .panel { background:white; border:1px solid #e2e8f0; border-radius:12px; padding:14px; }
        .nav-item { display:flex; align-items:center; gap:10px; padding:8px 10px; border-radius:7px; width:100%; text-align:left; }
        .nav-item:hover { background:#ffffff15; }
        .nav-active { background:var(--brand-logo); color:white; }
        .ico { width:18px; height:18px; flex-shrink:0; }
        button:focus-visible, a:focus-visible, input:focus-visible { outline:2px solid var(--brand-focus); outline-offset:3px; }
    </style>
@endsection

@section('body')
<body class="bg-slate-100 text-sm text-slate-900 antialiased" x-data="{ drawer:false, collapsed:false, notice:'', query:'' }" @keydown.escape.window="drawer=false; notice=''">
<div class="min-h-dvh lg:flex">
    <div x-cloak x-show="drawer" @click="drawer=false" class="fixed inset-0 z-30 bg-slate-950/50 lg:hidden" aria-hidden="true"></div>
    @hasSection('workspace-sidebar')
        @yield('workspace-sidebar')
    @else
        @include('components.navigation.sidebar')
    @endif
    <div class="min-w-0 flex-1">
        @hasSection('workspace-header')
            @yield('workspace-header')
        @else
            @include('components.navigation.header')
        @endif
        <main class="mx-auto max-w-[1600px] space-y-3 p-3 sm:p-5">
            @yield('workspace-content')
        </main>
    </div>
</div>
@stack('workspace-scripts')
</body>
@endsection
