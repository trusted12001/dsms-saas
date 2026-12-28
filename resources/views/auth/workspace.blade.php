@extends('layouts.base')
@section('title', 'DSMS | '.$workspace)
@section('body')
<body class="min-h-dvh bg-slate-50 text-slate-900">
<main class="mx-auto max-w-4xl p-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold">{{ $workspace }}</h1>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-lg border px-4 py-2" type="submit">Sign out</button></form>
    </div>
    <p class="mt-4">Signed in as {{ auth()->user()->name }}.</p>
    <nav class="mt-4 flex flex-wrap gap-4" aria-label="Authorized workspaces">
        @foreach (['developer' => 'Developer', 'super-admin' => 'Super Admin', 'business' => 'Business'] as $key => $label)
            @can('workspace.'.$key.'.access')
                <a class="underline brand-text" href="{{ route($key.'.home') }}">{{ $label }}</a>
            @endcan
        @endforeach
    </nav>
    <p class="mt-6 text-sm text-slate-600">Authentication checkpoint. Operational modules are not connected yet.</p>
</main>
</body>
@endsection
