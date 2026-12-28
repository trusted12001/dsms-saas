    <header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-slate-200 bg-white px-3 sm:px-5">
            <button type="button" @click="if (window.innerWidth >= 1024) { collapsed=!collapsed } else { drawer=!drawer }" aria-controls="sidebar" :aria-expanded="window.innerWidth >= 1024 ? !collapsed : drawer" aria-label="Toggle navigation" class="rounded p-2 hover:bg-slate-100">{!! $icon('menu') !!}</button>
            <span class="font-medium text-slate-600">Dashboard</span>
            <span class="ml-auto rounded-full brand-soft px-2 py-1 text-xs font-medium brand-text">Prototype · Demo data</span>
            <button type="button" aria-label="Notifications" @click="notice='Notifications are not connected in this prototype.'" class="rounded p-2 hover:bg-slate-100">{!! $icon('bell') !!}</button>
            <button type="button" aria-label="User profile" @click="notice='Administrator profile is illustrative.'" class="grid size-8 place-items-center rounded-full brand-soft font-bold brand-text">A</button>
        </header>
