@php
    $icon = static function (string $name): string {
        $path = base_path('node_modules/lucide-static/icons/'.$name.'.svg');
        return is_file($path) ? file_get_contents($path) : '';
    };
    $groups = ['Control centre' => ['Overview'=>'layout-dashboard','Organization'=>'building-2','Branding & themes'=>'palette','User administration'=>'users','Workspace access'=>'layers'], 'System & support'=>['Support centre'=>'headset','System diagnostics'=>'activity','Audit logs'=>'file-text']];
@endphp
<aside id="sidebar" :class="[drawer ? 'translate-x-0' : '-translate-x-full lg:translate-x-0', collapsed ? 'lg:w-16' : 'lg:w-56']" class="sidebar fixed inset-y-0 left-0 z-40 flex w-56 shrink-0 flex-col overflow-y-auto text-slate-300 transition-transform lg:sticky lg:top-0 lg:h-dvh">
    <div class="flex items-center gap-3 px-3 py-4"><span class="grid size-10 shrink-0 place-items-center rounded-xl brand-fill text-white" aria-hidden="true">@if(\App\Support\Organization::settings()->logo_path)<img src="{{ route('organization.logo') }}" alt="" class="size-full rounded-xl object-contain bg-white">@else{!! $icon('code') !!}@endif</span><div :class="collapsed && !drawer ? 'lg:hidden' : ''"><p class="text-lg font-bold text-white">{{ \App\Support\Organization::settings()->display_name }}</p><p class="text-xs">Developer Console</p></div><button type="button" @click="drawer=false" class="ml-auto lg:hidden" aria-label="Close navigation">✕</button></div>
    <nav class="flex-1 space-y-4 px-2" aria-label="Developer navigation">
        @foreach($groups as $group => $items)
            <div><p :class="collapsed && !drawer ? 'lg:hidden' : ''" class="mb-1 px-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ $group }}</p>
            @foreach($items as $label => $name)
                @php($target = match($label) {'Overview'=>route('developer.home'), 'Organization'=>route('developer.organization'), 'Branding & themes'=>route('developer.organization', ['tab'=>'branding']), 'User administration'=>route('developer.users.index'), 'Workspace access'=>route('developer.home').'#workspace-access', 'System diagnostics'=>route('developer.home').'#system-information', default=>null})
                @if($target)
                    <a href="{{ $target }}" @click="drawer=false" title="{{ $label }}" aria-label="{{ $label }}" @if(($label==='User administration' && request()->routeIs('developer.users.*')) || ($label==='Overview' && request()->routeIs('developer.home')) || ($label==='Organization' && request()->routeIs('developer.organization') && request('tab')!=='branding') || ($label==='Branding & themes' && request()->routeIs('developer.organization') && request('tab')==='branding')) aria-current="page" @endif class="nav-item {{ (($label==='User administration' && request()->routeIs('developer.users.*')) || ($label==='Overview' && request()->routeIs('developer.home')) || ($label==='Organization' && request()->routeIs('developer.organization') && request('tab')!=='branding') || ($label==='Branding & themes' && request()->routeIs('developer.organization') && request('tab')==='branding')) ? 'nav-active' : '' }}"><span class="ico [&>svg]:size-full" aria-hidden="true">{!! $icon($name) !!}</span><span :class="collapsed && !drawer ? 'lg:hidden' : ''">{{ $label }}</span></a>
                @else
                    <div class="nav-item opacity-70" title="{{ $label }} — planned"><span class="ico [&>svg]:size-full" aria-hidden="true">{!! $icon($name) !!}</span><span :class="collapsed && !drawer ? 'lg:hidden' : ''">{{ $label }} <small class="block text-[10px]">Planned</small></span></div>
                @endif
            @endforeach</div>
        @endforeach
    </nav>
    <div class="mt-4 border-t border-white/10 p-3"><p class="font-semibold text-white" :class="collapsed && !drawer ? 'lg:hidden' : ''">{{ auth()->user()->name }}</p><p class="text-xs" :class="collapsed && !drawer ? 'lg:hidden' : ''">Developer · System authority</p></div>
</aside>
