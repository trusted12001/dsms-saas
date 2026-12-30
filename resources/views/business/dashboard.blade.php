@extends('layouts.app')
@section('title', 'DSMS | Business Dashboard')
@section('workspace-sidebar')
@include('business.sidebar')
@endsection
@section('workspace-header')
@include('business.header')
@endsection
@php
    $icon = static function ($name) {
        $path = base_path('node_modules/lucide-static/icons/'.$name.'.svg');
        return is_file($path) ? file_get_contents($path) : '';
    };
    $actions = [['Register student','New enrollment','user-plus','brand-action','students.create'], ['Record payment','Receive a payment','wallet','bg-emerald-700','payments.create'], ['Top up payment','Existing student','circle-plus','bg-cyan-700','payments.create']];
    $metrics = [['Received today','wallet','reports.financial.view'], ['Outstanding fees','circle-alert','reports.financial.view'], ['New registrations','user-plus','students.view'], ['Monthly revenue','chart-no-axes-combined','reports.financial.view']];
@endphp
@section('workspace-content')
<section class="welcome rounded-xl px-4 py-3 text-white sm:px-5">
    <p class="text-xs font-semibold brand-muted">BUSINESS WORKSPACE</p><h1 class="mt-1 text-xl font-bold sm:text-2xl">Welcome back, {{ auth()->user()->name }}</h1><p class="mt-1 text-xs brand-muted sm:text-sm">Manage enrollments, payments and daily driving school operations.</p>
</section>
<section aria-label="Priority actions" class="grid gap-2 sm:grid-cols-3">
    @foreach($actions as [$label,$description,$name,$color,$permission])
        @can($permission)
            <button type="button" disabled class="{{ $color }} flex items-center gap-3 rounded-xl p-3 text-left text-white opacity-80 cursor-not-allowed"><span class="grid size-10 shrink-0 place-items-center rounded-lg bg-white/15" aria-hidden="true">{!! $icon($name) !!}</span><span><span class="block font-bold">{{ $label }}</span><span class="block text-xs">{{ $description }} · Planned</span></span></button>
        @endcan
    @endforeach
</section>
<section aria-label="Key performance indicators" class="grid grid-cols-2 gap-2 xl:grid-cols-4">
    @foreach($metrics as [$label,$name,$permission])
        @can($permission)
            <article class="panel"><div class="flex items-center gap-2"><span class="brand-text brand-soft grid size-8 shrink-0 place-items-center rounded-lg [&>svg]:size-4" aria-hidden="true">{!! $icon($name) !!}</span><h2 class="text-xs font-medium text-slate-600">{{ $label }}</h2></div><p class="mt-2 text-xl font-bold text-slate-500">—</p><p class="mt-1 text-xs text-slate-500">Module pending</p></article>
        @endcan
    @endforeach
</section>
@can('students.view')
@can('payments.view')
<x-ui.panel>
    <div class="flex flex-wrap items-center justify-between gap-2"><div><h2 class="font-bold">Outstanding student balances</h2><p class="text-xs text-slate-500">Search will be available when student and payment modules are connected.</p></div><x-forms.search disabled aria-label="Search by phone number, name or student ID" placeholder="Phone number, name or ID" class="w-full sm:w-64" /></div>
    <div class="mt-3"><x-ui.table><thead class="bg-slate-50 text-slate-600"><tr><th class="p-2" scope="col">Student</th><th class="hidden p-2 md:table-cell" scope="col">Phone number</th><th class="p-2 text-right" scope="col">Agreed fee</th><th class="p-2 text-right" scope="col">Paid</th><th class="p-2 text-right" scope="col">Outstanding</th><th class="p-2 text-right" scope="col">Action</th></tr></thead><tbody><tr><td colspan="6" class="p-6 text-center text-slate-500">Student and payment modules not connected yet.</td></tr></tbody></x-ui.table></div>
</x-ui.panel>
@endcan
@endcan
@can('reports.financial.view')
<section class="grid gap-3 xl:grid-cols-[1.6fr_1fr]">
    @foreach(['Revenue overview','Payment status'] as $label)
        <article class="panel"><h2 class="font-bold">{{ $label }}</h2><div class="grid h-36 place-items-center text-sm text-slate-500">Awaiting payment data</div></article>
    @endforeach
</section>
@endcan
<footer class="text-center text-xs text-slate-500">DSMS · Operational modules pending</footer>
@endsection
