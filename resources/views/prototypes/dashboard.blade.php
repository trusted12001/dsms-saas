@extends('layouts.app')

@section('title', 'DSMS | Dashboard prototype')

@push('workspace-scripts')
@vite('resources/js/prototypes/dashboard.js')
@endpush

@php
    $groups = [
        'Workspace' => ['Dashboard'=>'layout-dashboard','Students'=>'graduation-cap','Payments'=>'wallet','Instructors'=>'users','Lessons'=>'calendar-days','Vehicles'=>'car-front','Courses'=>'book-open'],
        'Finance & reporting' => ['Expenses'=>'receipt','Reports'=>'chart-no-axes-combined'],
        'Administration' => ['Staff & users'=>'shield-check','Settings'=>'settings'],
    ];
    $actions = [ ['Register student','New enrolment','user-plus','brand-action'], ['Record payment','Receive a payment','wallet','bg-emerald-700'], ['Top up payment','Existing student','circle-plus','bg-cyan-700'] ];
    $metrics = [ ['Received today','₦185,000','12 payments','wallet','text-emerald-700 bg-emerald-50'], ['Outstanding fees','₦1.24m','38 part-paid students','circle-alert','text-amber-800 bg-amber-50'], ['New registrations','18','This month','user-plus','brand-text brand-soft'], ['Monthly revenue','₦2.48m','Illustrative total','chart-no-axes-combined','text-violet-700 bg-violet-50'] ];
    $students = [ ['DSMS-0001','Student 001','000 000 00001','₦100,000','₦65,000','₦35,000'], ['DSMS-0002','Student 002','000 000 00002','₦80,000','₦40,000','₦40,000'], ['DSMS-0003','Student 003','000 000 00003','₦120,000','₦90,000','₦30,000'] ];
    $icon = static function ($name) {
        $path = base_path('node_modules/lucide-static/icons/'.$name.'.svg');
        return is_file($path) ? file_get_contents($path) : '';
    };
@endphp

@section('workspace-content')
            <section class="welcome rounded-xl px-4 py-3 text-white sm:px-5">
                <p class="text-xs font-semibold brand-muted">BUSINESS WORKSPACE</p><h1 class="mt-1 text-xl font-bold sm:text-2xl">Welcome back, Administrator</h1><p class="mt-1 text-xs brand-muted sm:text-sm">Manage enrolments, payments and daily driving school operations.</p>
            </section>
            <section aria-label="Priority actions" class="grid gap-2 sm:grid-cols-3">
                @foreach($actions as [$label,$description,$name,$color])
                    <button type="button" @click="notice={{ \Illuminate\Support\Js::from($label.' — workflow preview only. No records will be created.') }}" class="{{ $color }} flex items-center gap-3 rounded-xl p-3 text-left text-white hover:brightness-110">
                        <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-white/15" aria-hidden="true">{!! $icon($name) !!}</span><span><span class="block font-bold">{{ $label }}</span><span class="block text-xs text-white/90">{{ $description }}</span></span><span class="ml-auto" aria-hidden="true">→</span>
                    </button>
                @endforeach
            </section>
            <div x-cloak x-show="notice" role="status" class="flex items-center justify-between gap-3 rounded-lg border brand-border brand-soft p-3 brand-text"><span x-text="notice"></span><button type="button" @click="notice=''" aria-label="Dismiss message">✕</button></div>
            <section aria-label="Key performance indicators" class="grid grid-cols-2 gap-2 xl:grid-cols-4">
                @foreach($metrics as [$label,$value,$detail,$name,$color])
                    <article class="panel"><div class="flex items-center gap-2"><span class="{{ $color }} grid size-8 shrink-0 place-items-center rounded-lg [&>svg]:size-4" aria-hidden="true">{!! $icon($name) !!}</span><h2 class="text-xs font-medium text-slate-600">{{ $label }}</h2></div><p class="mt-2 text-xl font-bold tracking-tight sm:text-2xl">{{ $value }}</p><p class="mt-1 text-xs text-slate-500">{{ $detail }}</p></article>
                @endforeach
            </section>
            <x-ui.panel><div class="flex flex-wrap items-center justify-between gap-2"><div><h2 class="font-bold">Outstanding student balances</h2><p class="text-xs text-slate-500">Find an existing student and record a top-up.</p></div><x-forms.search x-model="query" aria-label="Search by phone number, name or student ID" placeholder="Phone number, name or ID" class="w-full sm:w-64" /></div>
                <div class="mt-3"><x-ui.table><thead class="bg-slate-50 text-slate-600"><tr><th class="p-2" scope="col">Student</th><th class="hidden p-2 md:table-cell" scope="col">Phone number</th><th class="p-2 text-right">Course fee</th><th class="p-2 text-right">Paid</th><th class="p-2 text-right">Outstanding</th><th class="p-2 text-right">Action</th></tr></thead><tbody>
                    @foreach($students as [$id,$name,$phone,$fee,$paid,$balance])
                        <tr x-show="{{ \Illuminate\Support\Js::from(strtolower($name.' '.$id)) }}.includes(query.trim().toLowerCase()) || (query.trim().length > 0 && /^[0-9+() -]+$/.test(query.trim()) && query.replace(/[^0-9]/g, '').length > 0 && {{ \Illuminate\Support\Js::from(preg_replace('/[^0-9]/', '', $phone)) }}.includes(query.replace(/[^0-9]/g, '')))" class="border-b border-slate-100"><td class="p-2"><span class="block font-semibold">{{ $name }}</span><span class="block text-slate-500">{{ $id }}</span><span class="block text-slate-500 md:hidden">{{ $phone }}</span></td><td class="hidden p-2 tabular-nums md:table-cell">{{ $phone }}</td><td class="p-2 text-right">{{ $fee }}</td><td class="p-2 text-right text-emerald-700">{{ $paid }}</td><td class="p-2 text-right font-semibold text-amber-800">{{ $balance }}</td><td class="p-2 text-right"><x-ui.button x-on:click="notice={{ \Illuminate\Support\Js::from('Top up '.$name.' — demo only. Outstanding: '.$balance) }}" class="brand-soft px-3 py-2 brand-text">Top up</x-ui.button></td></tr>
                    @endforeach
                </tbody></x-ui.table></div>
            </x-ui.panel>
            <section class="grid gap-3 xl:grid-cols-[1.6fr_1fr]">
                <article class="panel"><div class="flex justify-between gap-2"><div><h2 class="font-bold">Revenue overview</h2><p class="text-xs text-slate-500">Monthly collections · sample data</p></div><span class="text-xs text-slate-500">2026</span></div><div class="mt-3 h-40"><canvas id="revenue-chart" role="img" aria-label="Illustrative monthly revenue chart">Monthly revenue sample chart</canvas></div></article>
                <article class="panel"><h2 class="font-bold">Payment status</h2><p class="text-xs text-slate-500">Illustrative student accounts</p><div class="mt-3 flex items-center gap-4"><div class="h-36 min-w-0 flex-1"><canvas id="payment-chart" role="img" aria-label="120 fully paid, 38 part paid, 12 unpaid">120 fully paid, 38 part paid, 12 unpaid</canvas></div><div class="space-y-2 text-xs"><p><span class="mr-1 text-emerald-600">●</span> Fully paid · 120</p><p><span class="mr-1 text-indigo-600">●</span> Part paid · 38</p><p><span class="mr-1 text-amber-600">●</span> Unpaid · 12</p></div></div></article>
            </section>
            <footer class="text-center text-xs text-slate-500">DSMS · Local prototype · No live transactions</footer>
@endsection
