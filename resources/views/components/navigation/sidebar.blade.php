    <aside id="sidebar" :class="[drawer ? 'translate-x-0' : '-translate-x-full lg:translate-x-0', collapsed ? 'lg:w-16' : 'lg:w-56']" class="sidebar fixed inset-y-0 left-0 z-40 flex w-56 shrink-0 flex-col overflow-y-auto text-slate-300 transition-transform lg:sticky lg:top-0 lg:h-dvh">
        <div class="flex items-center gap-3 px-3 py-4">
            <span class="grid size-10 shrink-0 place-items-center rounded-xl brand-fill text-white" aria-hidden="true">{!! $icon('car-front') !!}</span>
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
        <div class="mt-4 border-t border-white/10 p-3"><div class="flex items-center gap-2"><span class="grid size-8 shrink-0 place-items-center rounded-full brand-fill font-bold text-white">A</span><div :class="collapsed && !drawer ? 'lg:hidden' : ''"><p class="font-semibold text-white">Administrator</p><p class="text-xs">Business workspace</p></div></div></div>
    </aside>
