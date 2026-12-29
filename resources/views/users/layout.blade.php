@extends('layouts.app')
@section('title', 'DSMS | User Administration')
@section('workspace-sidebar')
@if(request()->routeIs('developer.*'))
@include('developer.sidebar')
@else
<aside id="sidebar" :class="[drawer ? 'translate-x-0' : '-translate-x-full lg:translate-x-0', collapsed ? 'lg:w-16' : 'lg:w-56']" class="sidebar fixed inset-y-0 left-0 z-40 flex w-56 shrink-0 flex-col text-white lg:sticky lg:top-0 lg:h-dvh"><div class="p-4 font-bold">{{ \App\Support\Organization::settings()->display_name }} · Super Admin</div><nav class="space-y-2 p-2"><a class="nav-item" href="{{ route('super-admin.home') }}">Overview</a><a class="nav-item nav-active" href="{{ route('super-admin.users.index') }}">User administration</a></nav></aside>
@endif
@endsection
@section('workspace-header')
@if(request()->routeIs('developer.*'))
@include('developer.header')
@else
<header class="sticky top-0 z-20 flex h-14 items-center gap-3 bg-white px-4 border-b"><button type="button" @click="drawer=!drawer; collapsed=!collapsed" aria-label="Toggle navigation">☰</button><span>Super Admin / User administration</span><form class="ml-auto" method="POST" action="{{ route('logout') }}">@csrf<button class="rounded border px-3 py-2">Sign out</button></form></header>
@endif
@endsection
