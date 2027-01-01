@php
    $icon = static function (string $name): string {
        $path = base_path('node_modules/lucide-static/icons/'.$name.'.svg');
        return is_file($path) ? file_get_contents($path) : '';
    };
    $groups = [
        'Workspace' => [
            ['Dashboard','layout-dashboard','dashboard.view','business.home'],
            ['Students','graduation-cap','students.view',null],
            ['Payments','wallet','payments.view',null],
            ['Training Packages','package','packages.view','business.packages.index'],
            ['Instructors','users','instructors.manage',null],
            ['Lessons','calendar-days','lessons.manage',null],
            ['Vehicles','car-front','vehicles.manage',null],
        ],
        'Finance & reporting' => [
            ['Expenses','receipt','expenses.create',null],
            ['Reports','chart-no-axes-combined',['reports.financial.view','reports.operational.view'],null],
        ],
        'Administration' => [
            ['Administration overview','shield-check','users.manage','business.administration'],
            ['User Administration','users','users.manage','business.users.index'],
            ['Roles & Permissions','shield-check','roles.business.assign','business.roles'],
            ['Audit History','history','audit.local.view','business.audit'],
            ['Branch Management','building-2','settings.business.manage','business.branches.index'],
            ['Settings','settings','settings.business.manage',null],
        ],
    ];
@endphp
<aside id="sidebar" :class="[drawer ? 'translate-x-0' : '-translate-x-full lg:translate-x-0', collapsed ? 'lg:w-16' : 'lg:w-56']" class="sidebar fixed inset-y-0 left-0 z-40 flex w-56 shrink-0 flex-col overflow-y-auto text-slate-300 transition-transform lg:sticky lg:top-0 lg:h-dvh">
    <div class="flex items-center gap-3 px-3 py-4"><span class="grid size-10 shrink-0 place-items-center rounded-xl brand-fill text-white" aria-hidden="true">@if(\App\Support\Organization::settings()->logo_path)<img src="{{ route('organization.logo') }}" alt="" class="size-full rounded-xl object-contain bg-white">@else{!! $icon('car-front') !!}@endif</span><div :class="collapsed && !drawer ? 'lg:hidden' : ''"><p class="text-lg font-bold text-white">{{ \App\Support\Organization::settings()->display_name }}</p><p class="text-xs">Business workspace</p></div><button type="button" @click="drawer=false" class="ml-auto lg:hidden" aria-label="Close navigation">✕</button></div>
    <nav class="flex-1 space-y-1 px-2" aria-label="Business navigation">
        @foreach($groups as $group => $items)
            @php($visible = collect($items)->filter(fn ($item) => auth()->user()->canAny((array) $item[2]) && ($item[0] !== 'Branch Management' || \App\Auth\EffectiveRole::role(auth()->user()) === \App\Auth\Role::BusinessOwner) && ($item[3] || app()->environment(['local','testing']))))
            @if($visible->isNotEmpty())
                <p :class="collapsed && !drawer ? 'lg:hidden' : ''" class="mb-1 mt-3 px-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ $group }}</p>
                @foreach($visible as [$label,$name,$permission,$target])
                    @if($target)
                        <a href="{{ route($target) }}" @if(request()->routeIs(match($target) { 'business.users.index' => 'business.users.*', 'business.branches.index' => 'business.branches.*', 'business.packages.index' => 'business.packages.*', default => $target })) aria-current="page" @endif title="{{ $label }}" aria-label="{{ $label }}" class="nav-item {{ request()->routeIs(match($target) { 'business.users.index' => 'business.users.*', 'business.branches.index' => 'business.branches.*', 'business.packages.index' => 'business.packages.*', default => $target }) ? 'nav-active' : '' }}"><span class="ico [&>svg]:size-full" aria-hidden="true">{!! $icon($name) !!}</span><span :class="collapsed && !drawer ? 'lg:hidden' : ''">{{ $label }}</span></a>
                    @else
                        <span aria-disabled="true" title="{{ $label }} — Planned" class="nav-item opacity-75"><span class="ico [&>svg]:size-full" aria-hidden="true">{!! $icon($name) !!}</span><span :class="collapsed && !drawer ? 'lg:hidden' : ''">{{ $label }} <span class="block text-[10px] text-slate-400">Planned</span></span></span>
                    @endif
                @endforeach
            @endif
        @endforeach
    </nav>
    <div class="mt-4 border-t border-white/10 p-3"><p class="font-semibold text-white" :class="collapsed && !drawer ? 'lg:hidden' : ''">{{ auth()->user()->name }}</p><p class="text-xs" :class="collapsed && !drawer ? 'lg:hidden' : ''">{{ str(\App\Auth\EffectiveRole::role(auth()->user())?->value)->replace('-', ' ')->title() }}</p></div>
</aside>
