@extends('layouts.guest')

@section('title', 'DSMS | Sign in')

@section('body')
<body class="min-h-dvh bg-slate-50 text-slate-900 antialiased">
<main class="login-shell">
    <section class="brand-panel relative flex flex-col justify-between overflow-hidden p-6 text-white sm:p-8 lg:px-12 lg:py-6">
        <div class="flex items-center gap-2.5">
            <div class="grid size-9 place-items-center rounded-xl brand-fill" aria-hidden="true">
                @if(\App\Support\Organization::settings()->logo_path)<img src="{{ route('organization.logo') }}" alt="" class="size-full rounded-xl object-contain bg-white">@else
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="size-6"><path d="m5 11 2-5h10l2 5M5 11h14l2 3v4H3v-4l2-3ZM6 18v2m12-2v2M7 15h2m6 0h2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                @endif
            </div>
            <div><p class="text-xl font-bold tracking-tight">{{ \App\Support\Organization::settings()->display_name }}</p><p class="text-xs text-slate-300">Driving School Management System</p></div>
        </div>
        <div class="brand-content relative">
            <p class="mb-3 text-xs font-bold tracking-widest brand-highlight uppercase">Your digital driving school</p>
            <h1 class="text-3xl font-bold leading-tight tracking-tight sm:text-4xl lg:text-[clamp(2rem,3.3vw,2.75rem)]">Drive smarter.<br><span class="brand-highlight">Grow faster.</span></h1>
            <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-300">Your students, instructors, lessons and finances. One powerful digital workspace.</p>
            <div class="brand-preview rounded-xl border border-white/20 bg-white/10 p-2.5 lg:block" aria-label="Illustrative dashboard preview">
                <p class="mb-2 text-xs text-slate-300">Sample dashboard · illustrative data</p>
                <div class="grid grid-cols-3 gap-2">
                    @foreach (['Students'=>'248','Lessons'=>'86','Instructors'=>'12'] as $label => $value)
                        <div class="rounded-lg bg-white/10 p-2.5"><p class="text-xs text-slate-300">{{ $label }}</p><p class="mt-1 text-xl font-bold">{{ $value }}</p></div>
                    @endforeach
                </div>
                <svg viewBox="0 0 300 60" class="mt-3 h-[clamp(70px,13vh,110px)] w-full" aria-hidden="true"><path d="M0 53 30 44 60 48 90 29 120 36 150 20 180 29 210 12 240 22 270 8 300 4" fill="none" stroke="var(--brand-highlight)" stroke-width="3" stroke-linejoin="round"/></svg>
            </div>
        </div>
        <p class="brand-footer text-xs text-slate-300">Intelligent management. Real results.</p>
    </section>
    <section class="login-panel flex flex-col justify-center px-6 py-8 sm:px-10 lg:px-12 lg:py-6" x-data="{ show: false }">
        <div class="login-card mx-auto w-full">
            <p class="mb-2 text-xs font-bold tracking-widest brand-text uppercase">Staff workspace</p>
            <h2 class="text-3xl font-bold tracking-tight">Welcome back</h2>
            <p class="mt-2 text-sm text-slate-600">Sign in to manage your driving school.</p>
            @if ($errors->any())
                <div role="alert" class="mt-4 rounded-lg border border-red-300 bg-red-50 p-2.5 text-sm text-red-800">{{ $errors->first() }}</div>
            @endif
            <form class="login-fields" method="POST" action="{{ route('login.store') }}">
                @csrf
                <div><label for="email" class="mb-1.5 block text-sm font-semibold">Email address</label><input id="email" name="email" value="{{ old('email') }}" autocomplete="username" type="email" required placeholder="name@example.com" class="w-full rounded-lg border border-slate-400 bg-white px-3 py-2.5 focus-visible:outline-2 focus-visible:outline-[var(--brand-focus)]"></div>
                <div><label for="password" class="mb-1.5 block text-sm font-semibold">Password</label><div class="flex rounded-lg border border-slate-400 bg-white focus-within:outline-2 focus-within:outline-[var(--brand-focus)]"><input id="password" name="password" autocomplete="current-password" x-bind:type="show ? 'text' : 'password'" type="password" required placeholder="Enter your password" class="min-w-0 flex-1 rounded-lg px-3 py-2.5 outline-none"><button type="button" x-on:click="show = !show" x-bind:aria-pressed="show" class="px-4 text-sm font-semibold brand-text" x-text="show ? 'Hide' : 'Show'">Show</button></div></div>
                <p class="text-xs text-slate-600">Need access or password assistance? Contact your administrator.</p>
                <button type="submit" class="brand-button w-full rounded-lg px-3 py-2.5 font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--brand-focus)]">Sign in <span aria-hidden="true">→</span></button>
            </form>
            <p class="login-footer text-center text-xs text-slate-600">© {{ date('Y') }} {{ \App\Support\Organization::settings()->display_name }} · All rights reserved</p>
        </div>
    </section>
</main>
</body>
@endsection
