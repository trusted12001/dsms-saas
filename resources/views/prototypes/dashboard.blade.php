<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DSMS | Dashboard prototype</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --brand-dark:#0f172a; --brand-primary:#4f46e5; --brand-secondary:#8b5cf6; --brand-accent:#06b6d4; --brand-surface:#f8fafc; }
        [x-cloak] { display:none !important; }
        .sidebar { background:linear-gradient(155deg,var(--brand-dark),#1e1b4b); }
        .welcome { background:linear-gradient(110deg,#4338ca,#6d28d9); }
        .panel { background:white; border:1px solid #e2e8f0; border-radius:12px; padding:14px; }
        .nav-item { display:flex; align-items:center; gap:10px; padding:8px 10px; border-radius:7px; width:100%; text-align:left; }
        .nav-item:hover { background:#ffffff15; }
        .nav-active { background:var(--brand-primary); color:white; }
        .ico { width:18px; height:18px; flex-shrink:0; }
        button:focus-visible, a:focus-visible, input:focus-visible { outline:2px solid #0891b2; outline-offset:3px; }
    </style>
</head>
@php
    $groups = [
        'Workspace' => ['Dashboard'=>'layout-dashboard','Students'=>'graduation-cap','Payments'=>'wallet','Instructors'=>'users','Lessons'=>'calendar-days','Vehicles'=>'car-front','Courses'=>'book-open'],
        'Finance & reporting' => ['Expenses'=>'receipt','Reports'=>'chart-no-axes-combined'],
        'Administration' => ['Staff & users'=>'shield-check','Settings'=>'settings'],
    ];
    $actions = [ ['Register student','New enrolment','user-plus','bg-indigo-700'], ['Record payment','Receive a payment','wallet','bg-emerald-700'], ['Top up payment','Existing student','circle-plus','bg-cyan-700'] ];
    $metrics = [ ['Received today','₦185,000','12 payments','wallet','text-emerald-700 bg-emerald-50'], ['Outstanding fees','₦1.24m','38 part-paid students','circle-alert','text-amber-800 bg-amber-50'], ['New registrations','18','This month','user-plus','text-indigo-700 bg-indigo-50'], ['Monthly revenue','₦2.48m','Illustrative total','chart-no-axes-combined','text-violet-700 bg-violet-50'] ];
    $students = [ ['DSMS-0001','Student 001','000 000 00001','₦100,000','₦65,000','₦35,000'], ['DSMS-0002','Student 002','000 000 00002','₦80,000','₦40,000','₦40,000'], ['DSMS-0003','Student 003','000 000 00003','₦120,000','₦90,000','₦30,000'] ];
    $icon = static function ($name) {
        $path = base_path('node_modules/lucide-static/icons/'.$name.'.svg');
        return is_file($path) ? file_get_contents($path) : '';
    };
@endphp
<body class="bg-slate-100 text-sm text-slate-900 antialiased" x-data="{ drawer:false, collapsed:false, notice:'', query:'' }" @keydown.escape.window="drawer=false; notice=''">
<div class="min-h-dvh lg:flex">
    <div x-cloak x-show="drawer" @click="drawer=false" class="fixed inset-0 z-30 bg-slate-950/50 lg:hidden" aria-hidden="true"></div>
    <aside id="sidebar" :class="[drawer ? 'translate-x-0' : '-translate-x-full lg:translate-x-0', collapsed ? 'lg:w-16' : 'lg:w-56']" class="sidebar fixed inset-y-0 left-0 z-40 flex w-56 shrink-0 flex-col overflow-y-auto text-slate-300 transition-transform lg:sticky lg:top-0 lg:h-dvh">
        <div class="flex items-center gap-3 px-3 py-4">
            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-indigo-600 text-white" aria-hidden="true">{!! $icon('car-front') !!}</span>
            <div :class="collapsed && !drawer ? 'lg:hidden' : ''"><p class="text-lg font-bold text-white">DSMS</p><p class="text-[10px]">Driving School Management</p></div>
            <button type="button" @click="drawer=false" class="ml-auto lg:hidden" aria-label="Close navigation">✕</button>
        </div>
        <nav class="flex-1 space-y-4 px-2" aria-label="Main navigation">
            @foreach($groups as $group => $items)
                <div>
                    <p :class="collapsed && !drawer ? 'lg:hidden' : ''" class="mb-1 px-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ $group }}</p>
                    @foreach($items as $label => $name)
                        <button type="button" title="{{ $label }}" aria-label="{{ $label }}" @if($label === 'Dashboard') aria-current="page" @endif @click="drawer=false; notice={{ $label === 'Dashboard' ? \Illuminate\Support\Js::from('') : \Illuminate\Support\Js::from($label.' — module not connected in this prototype.') }}" class="nav-item {{ $label === 'Dashboard' ? 'nav-active' : '' }}">
                            <span class="ico [&>svg]:size-full" aria-hidden="true">{!! $icon($name) !!}</span><span :class="collapsed && !drawer ? 'lg:hidden' : ''">{{ $label }}</span>
                        </button>
                    @endforeach
                </div>
            @endforeach
        </nav>
        <div class="mt-4 border-t border-white/10 p-3"><div class="flex items-center gap-2"><span class="grid size-8 shrink-0 place-items-center rounded-full bg-indigo-600 font-bold text-white">A</span><div :class="collapsed && !drawer ? 'lg:hidden' : ''"><p class="font-semibold text-white">Administrator</p><p class="text-xs">Business workspace</p></div></div></div>
    </aside>
    <div class="min-w-0 flex-1">
        <header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-slate-200 bg-white px-3 sm:px-5">
            <button type="button" @click="if (window.innerWidth >= 1024) { collapsed=!collapsed } else { drawer=!drawer }" aria-controls="sidebar" :aria-expanded="window.innerWidth >= 1024 ? !collapsed : drawer" aria-label="Toggle navigation" class="rounded p-2 hover:bg-slate-100">{!! $icon('menu') !!}</button>
            <span class="font-medium text-slate-600">Dashboard</span>
            <span class="ml-auto rounded-full bg-indigo-50 px-2 py-1 text-xs font-medium text-indigo-700">Prototype · Demo data</span>
            <button type="button" aria-label="Notifications" @click="notice='Notifications are not connected in this prototype.'" class="rounded p-2 hover:bg-slate-100">{!! $icon('bell') !!}</button>
            <button type="button" aria-label="User profile" @click="notice='Administrator profile is illustrative.'" class="grid size-8 place-items-center rounded-full bg-indigo-100 font-bold text-indigo-700">A</button>
        </header>
        <main class="mx-auto max-w-[1600px] space-y-3 p-3 sm:p-5">
            <section class="welcome rounded-xl px-4 py-3 text-white sm:px-5">
                <p class="text-xs font-semibold text-indigo-100">BUSINESS WORKSPACE</p><h1 class="mt-1 text-xl font-bold sm:text-2xl">Welcome back, Administrator</h1><p class="mt-1 text-xs text-indigo-100 sm:text-sm">Manage enrolments, payments and daily driving school operations.</p>
            </section>
            <section aria-label="Priority actions" class="grid gap-2 sm:grid-cols-3">
                @foreach($actions as [$label,$description,$name,$color])
                    <button type="button" @click="notice={{ \Illuminate\Support\Js::from($label.' — workflow preview only. No records will be created.') }}" class="{{ $color }} flex items-center gap-3 rounded-xl p-3 text-left text-white hover:brightness-110">
                        <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-white/15" aria-hidden="true">{!! $icon($name) !!}</span><span><span class="block font-bold">{{ $label }}</span><span class="block text-xs text-white/90">{{ $description }}</span></span><span class="ml-auto" aria-hidden="true">→</span>
                    </button>
                @endforeach
            </section>
            <div x-cloak x-show="notice" role="status" class="flex items-center justify-between gap-3 rounded-lg border border-indigo-200 bg-indigo-50 p-3 text-indigo-900"><span x-text="notice"></span><button type="button" @click="notice=''" aria-label="Dismiss message">✕</button></div>
            <section aria-label="Key performance indicators" class="grid grid-cols-2 gap-2 xl:grid-cols-4">
                @foreach($metrics as [$label,$value,$detail,$name,$color])
                    <article class="panel"><div class="flex items-center gap-2"><span class="{{ $color }} grid size-8 shrink-0 place-items-center rounded-lg [&>svg]:size-4" aria-hidden="true">{!! $icon($name) !!}</span><h2 class="text-xs font-medium text-slate-600">{{ $label }}</h2></div><p class="mt-2 text-xl font-bold tracking-tight sm:text-2xl">{{ $value }}</p><p class="mt-1 text-xs text-slate-500">{{ $detail }}</p></article>
                @endforeach
            </section>
            <section class="panel"><div class="flex flex-wrap items-center justify-between gap-2"><div><h2 class="font-bold">Outstanding student balances</h2><p class="text-xs text-slate-500">Find an existing student and record a top-up.</p></div><input type="search" x-model="query" aria-label="Search by phone number, name or student ID" placeholder="Phone number, name or ID" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs sm:w-64"></div>
                <div class="mt-3 overflow-x-auto"><table class="w-full whitespace-nowrap text-left text-xs"><thead class="bg-slate-50 text-slate-600"><tr><th class="p-2" scope="col">Student</th><th class="hidden p-2 md:table-cell" scope="col">Phone number</th><th class="p-2 text-right">Course fee</th><th class="p-2 text-right">Paid</th><th class="p-2 text-right">Outstanding</th><th class="p-2 text-right">Action</th></tr></thead><tbody>
                    @foreach($students as [$id,$name,$phone,$fee,$paid,$balance])
                        <tr x-show="{{ \Illuminate\Support\Js::from(strtolower($name.' '.$id)) }}.includes(query.trim().toLowerCase()) || (query.trim().length > 0 && /^[0-9+() -]+$/.test(query.trim()) && query.replace(/[^0-9]/g, '').length > 0 && {{ \Illuminate\Support\Js::from(preg_replace('/[^0-9]/', '', $phone)) }}.includes(query.replace(/[^0-9]/g, '')))" class="border-b border-slate-100"><td class="p-2"><span class="block font-semibold">{{ $name }}</span><span class="block text-slate-500">{{ $id }}</span><span class="block text-slate-500 md:hidden">{{ $phone }}</span></td><td class="hidden p-2 tabular-nums md:table-cell">{{ $phone }}</td><td class="p-2 text-right">{{ $fee }}</td><td class="p-2 text-right text-emerald-700">{{ $paid }}</td><td class="p-2 text-right font-semibold text-amber-800">{{ $balance }}</td><td class="p-2 text-right"><button type="button" @click="notice={{ \Illuminate\Support\Js::from('Top up '.$name.' — demo only. Outstanding: '.$balance) }}" class="rounded-md bg-indigo-50 px-3 py-2 font-semibold text-indigo-700 hover:bg-indigo-100">Top up</button></td></tr>
                    @endforeach
                </tbody></table></div>
            </section>
            <section class="grid gap-3 xl:grid-cols-[1.6fr_1fr]">
                <article class="panel"><div class="flex justify-between gap-2"><div><h2 class="font-bold">Revenue overview</h2><p class="text-xs text-slate-500">Monthly collections · sample data</p></div><span class="text-xs text-slate-500">2026</span></div><div class="mt-3 h-40"><canvas id="revenue-chart" role="img" aria-label="Illustrative monthly revenue chart">Monthly revenue sample chart</canvas></div></article>
                <article class="panel"><h2 class="font-bold">Payment status</h2><p class="text-xs text-slate-500">Illustrative student accounts</p><div class="mt-3 flex items-center gap-4"><div class="h-36 min-w-0 flex-1"><canvas id="payment-chart" role="img" aria-label="120 fully paid, 38 part paid, 12 unpaid">120 fully paid, 38 part paid, 12 unpaid</canvas></div><div class="space-y-2 text-xs"><p><span class="mr-1 text-emerald-600">●</span> Fully paid · 120</p><p><span class="mr-1 text-indigo-600">●</span> Part paid · 38</p><p><span class="mr-1 text-amber-600">●</span> Unpaid · 12</p></div></div></article>
            </section>
            <footer class="text-center text-xs text-slate-500">DSMS · Local prototype · No live transactions</footer>
        </main>
    </div>
</div>
@vite('resources/js/prototypes/dashboard.js')
</body>
</html>
