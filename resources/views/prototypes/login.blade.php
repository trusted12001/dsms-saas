<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DSMS | Login prototype</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --brand-dark:#0f172a; --brand-primary:#4f46e5; --brand-secondary:#8b5cf6; --brand-accent:#06b6d4; --brand-surface:#f8fafc; }
        [x-cloak] { display:none !important; }
        .brand-panel { background: radial-gradient(ellipse at 90% 85%, #4338ca 0%, transparent 55%), var(--brand-dark); }
        .brand-button { background:var(--brand-primary); }
        .brand-button:hover { background:#3730a3; }
        /* Fit the entry screen to the viewport; allow accessible overflow when needed. */
        .login-shell { min-height: 100vh; min-height: 100dvh; display: grid; grid-template-columns: 1fr 1fr; }
        .brand-panel { padding: clamp(20px, 4vw, 48px); padding-block: clamp(18px, 4vh, 36px); gap: 16px; }
        .brand-content { margin: 0; }
        .brand-content h1 { font-size: clamp(32px, 3.2vw, 44px); line-height: 1.12; }
        .brand-content > p { margin-block: 10px; }
        .brand-preview { display: block; margin-top: 20px; padding: 12px; }
        .brand-preview svg { height: clamp(48px, 12vh, 90px); }
        .login-panel { padding: 24px clamp(20px, 4vw, 48px); }
        .login-card { max-width: 360px; }
        .login-card h2 { font-size: 28px; line-height: 1.2; }
        .login-fields { margin-top: 16px; display: grid; gap: 12px; }
        .login-fields > * { margin: 0; }
        .login-fields input:not([type=checkbox]), .brand-button { min-height: 42px; padding-block: 8px; font-size: 14px; }
        .login-footer { margin-top: 20px; }
        @media (max-height: 700px) and (min-width: 900px) {
            .brand-panel { padding-block: 20px; gap: 12px; }
            .brand-preview { margin-top: 14px; }
            .brand-preview svg { height: 56px; }
            .login-panel { padding-block: 16px; }
        }
        @media (max-height: 520px) and (min-width: 900px) {
            .brand-preview { display: none; }
        }
        @media (max-width: 899px) {
            .login-shell { grid-template-columns: 1fr; grid-template-rows: auto 1fr; }
            .brand-panel { padding: 16px 20px; }
            .brand-content, .brand-footer { display: none; }
            .login-panel { padding: 18px 20px; }
            .login-card { max-width: 400px; }
            .login-fields input:not([type=checkbox]) { font-size: 16px; min-height: 44px; }
            .brand-button { min-height: 44px; }
        }
        @media (max-width: 899px) and (max-height: 650px) {
            .brand-panel { padding-block: 10px; }
            .login-panel { padding-block: 12px; }
            .login-card h2 { font-size: 25px; }
            .login-fields { gap: 8px; margin-top: 10px; }
            .login-footer { margin-top: 12px; }
        }
    </style>
</head>
<body class="min-h-dvh bg-slate-50 text-slate-900 antialiased">
<main class="login-shell">
    <section class="brand-panel relative flex flex-col justify-between overflow-hidden p-6 text-white sm:p-8 lg:px-12 lg:py-6">
        <div class="flex items-center gap-2.5">
            <div class="grid size-9 place-items-center rounded-xl bg-indigo-600" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="size-6"><path d="m5 11 2-5h10l2 5M5 11h14l2 3v4H3v-4l2-3ZM6 18v2m12-2v2M7 15h2m6 0h2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div><p class="text-xl font-bold tracking-tight">DSMS</p><p class="text-xs text-slate-300">Driving School Management System</p></div>
        </div>
        <div class="brand-content relative">
            <p class="mb-3 text-xs font-bold tracking-widest text-cyan-300 uppercase">Your digital driving school</p>
            <h1 class="text-3xl font-bold leading-tight tracking-tight sm:text-4xl lg:text-[clamp(2rem,3.3vw,2.75rem)]">Drive smarter.<br><span class="text-cyan-300">Grow faster.</span></h1>
            <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-300">Your students, instructors, lessons and finances. One powerful digital workspace.</p>
            <div class="brand-preview rounded-xl border border-white/20 bg-white/10 p-2.5 lg:block" aria-label="Illustrative dashboard preview">
                <p class="mb-2 text-xs text-slate-300">Sample dashboard · illustrative data</p>
                <div class="grid grid-cols-3 gap-2">
                    @foreach (['Students'=>'248','Lessons'=>'86','Instructors'=>'12'] as $label => $value)
                        <div class="rounded-lg bg-white/10 p-2.5"><p class="text-xs text-slate-300">{{ $label }}</p><p class="mt-1 text-xl font-bold">{{ $value }}</p></div>
                    @endforeach
                </div>
                <svg viewBox="0 0 300 60" class="mt-3 h-[clamp(70px,13vh,110px)] w-full" aria-hidden="true"><path d="M0 53 30 44 60 48 90 29 120 36 150 20 180 29 210 12 240 22 270 8 300 4" fill="none" stroke="#67e8f9" stroke-width="3" stroke-linejoin="round"/></svg>
            </div>
        </div>
        <p class="brand-footer text-xs text-slate-300">Intelligent management. Real results.</p>
    </section>
    <section class="login-panel flex flex-col justify-center px-6 py-8 sm:px-10 lg:px-12 lg:py-6" x-data="{ show: false, notice: false }">
        <div class="login-card mx-auto w-full">
            <p class="mb-2 text-xs font-bold tracking-widest text-indigo-700 uppercase">Staff workspace</p>
            <h2 class="text-3xl font-bold tracking-tight">Welcome back</h2>
            <p class="mt-2 text-sm text-slate-600">Sign in to manage your driving school.</p>
            <p class="mt-4 rounded-lg border border-indigo-200 bg-indigo-50 p-2.5 text-xs text-indigo-900" role="status" x-text="notice ? 'Authentication and recovery are not connected.' : 'Design preview only. Do not enter real credentials.'">Design preview only. Do not enter real credentials.</p>
            <div class="login-fields">
                <div><label for="email" class="mb-1.5 block text-sm font-semibold">Email address</label><input id="email" type="email" required placeholder="name@example.com" class="w-full rounded-lg border border-slate-400 bg-white px-3 py-2.5 focus-visible:outline-2 focus-visible:outline-indigo-600"></div>
                <div><label for="password" class="mb-1.5 block text-sm font-semibold">Password</label><div class="flex rounded-lg border border-slate-400 bg-white focus-within:outline-2 focus-within:outline-indigo-600"><input id="password" x-bind:type="show ? 'text' : 'password'" type="password" required placeholder="Enter a sample password" class="min-w-0 flex-1 rounded-lg px-3 py-2.5 outline-none"><button type="button" x-on:click="show = !show" x-bind:aria-pressed="show" class="px-4 text-sm font-semibold text-indigo-700" x-text="show ? 'Hide' : 'Show'">Show</button></div></div>
                <div class="flex flex-wrap items-center justify-between gap-3 text-sm"><label class="flex items-center gap-2"><input type="checkbox" class="size-4 accent-indigo-600">Remember me</label><button type="button" x-on:click="notice = true" class="font-semibold text-indigo-700">Forgot password?</button></div>
                <button type="button" x-on:click="notice = true" class="brand-button w-full rounded-lg px-3 py-2.5 font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Sign in <span aria-hidden="true">→</span></button>
            </div>
            <p class="login-footer text-center text-xs text-slate-600">© {{ date('Y') }} DSMS · All rights reserved</p>
        </div>
    </section>
</main>
</body>
</html>
