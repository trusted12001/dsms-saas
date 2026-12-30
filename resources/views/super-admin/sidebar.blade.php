@php
    $icon = static function (string $name): string {
        $path = base_path('node_modules/lucide-static/icons/'.$name.'.svg');
        return is_file($path) ? file_get_contents($path) : '';
    };
    $items = ['Overview'=>['layout-dashboard','super-admin.home'], 'User administration'=>['users','super-admin.users.index'], 'Roles & permissions'=>['shield-check','super-admin.roles'], 'Audit history'=>['clipboard-list','super-admin.audit']];
@endphp
<aside id="sidebar" :class="[drawer ? 'translate-x-0' : '-translate-x-full lg:translate-x-0', collapsed ? 'lg:w-16' : 'lg:w-56']" class="sidebar fixed inset-y-0 left-0 z-40 flex w-56 shrink-0 flex-col overflow-y-auto text-slate-300 transition-transform lg:sticky lg:top-0 lg:h-dvh">
    <div class="flex items-center gap-3 px-3 py-4"><span class="grid size-10 shrink-0 place-items-center rounded-xl brand-fill text-white" aria-hidden="true">@if(\App\Support\Organization::settings()->logo_path)<img src="{{ route('organization.logo') }}" alt="" class="size-full rounded-xl object-contain bg-white">@else{!! $icon('shield-check') !!}@endif</span><div :class="collapsed && !drawer ? 'lg:hidden' : ''"><p class="text-lg font-bold text-white">{{ \App\Support\Organization::settings()->display_name }}</p><p class="text-xs">Super Admin</p></div><button type="button" @click="drawer=false" class="ml-auto lg:hidden" aria-label="Close navigation">✕</button></div>
    <nav class="flex-1 space-y-1 px-2" aria-label="Super Admin navigation">
        <p :class="collapsed && !drawer ? 'lg:hidden' : ''" class="mb-1 px-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">Administration</p>
        @foreach($items as $label => [$name,$target])
            @php($selected = request()->routeIs($target === 'super-admin.users.index' ? 'super-admin.users.*' : $target))
            <a href="{{ route($target) }}" @click="drawer=false" title="{{ $label }}" aria-label="{{ $label }}" @if($selected) aria-current="page" @endif class="nav-item {{ $selected ? 'nav-active' : '' }}"><span class="ico [&>svg]:size-full" aria-hidden="true">{!! $icon($name) !!}</span><span :class="collapsed && !drawer ? 'lg:hidden' : ''">{{ $label }}</span></a>
        @endforeach
    </nav>
    <div class="mt-4 border-t border-white/10 p-3"><p class="font-semibold text-white" :class="collapsed && !drawer ? 'lg:hidden' : ''">{{ auth()->user()->name }}</p><p class="text-xs" :class="collapsed && !drawer ? 'lg:hidden' : ''">Super Admin · Local workspace</p></div>
</aside>
