@php
    $links = [
        ['route' => 'folders-save-plans', 'label' => 'خطط الحفظ', 'active' => ['folders-save-plans', 'save-plans', 'edit-save-plan']],
        ['route' => 'folders-review-plans', 'label' => 'خطط المراجعة', 'active' => ['folders-review-plans', 'review-plans', 'edit-review-plan']],
        ['route' => 'add-save-plan', 'label' => 'إضافة خطة حفظ', 'active' => ['add-save-plan']],
        ['route' => 'add-review-plan', 'label' => 'إضافة خطة مراجعة', 'active' => ['add-review-plan']],
        ['route' => 'folders', 'label' => 'المجلدات', 'active' => ['folders', 'edit-folder']],
        ['route' => 'add-folder', 'label' => 'إضافة مجلد', 'active' => ['add-folder']],
    ];
@endphp

<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur dark:border-slate-800 dark:bg-slate-900/90">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <a href="{{ route('folders-save-plans') }}" class="flex shrink-0 items-center gap-2.5">
                <img src="{{ asset('logo.jpg') }}" alt="" class="h-9 w-9 rounded-xl object-cover ring-1 ring-slate-200 dark:ring-slate-700">
                <span class="text-base font-bold text-slate-900 dark:text-white">دار الفلاح</span>
            </a>

            {{-- Desktop links --}}
            <div class="hidden flex-1 items-center gap-1 lg:flex">
                @foreach ($links as $link)
                    <x-nav-link :href="route($link['route'])" :active="request()->routeIs(...$link['active'])">
                        {{ $link['label'] }}
                    </x-nav-link>
                @endforeach
            </div>

            <div class="flex items-center gap-1">
                <x-theme-toggle />

                {{-- Desktop user menu --}}
                <div class="hidden lg:block">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button type="button" class="inline-flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                                <span class="max-w-[8rem] truncate">{{ Auth::user()->name }}</span>
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">الملف الشخصي</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    تسجيل الخروج
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>

                {{-- Hamburger --}}
                <button type="button" x-on:click="open = !open" class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-slate-500 transition hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800 lg:hidden"
                    x-bind:aria-expanded="open.toString()" aria-label="القائمة">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div x-show="open" x-cloak x-transition.origin.top class="border-t border-slate-200 dark:border-slate-800 lg:hidden">
        <div class="space-y-1 px-4 py-3">
            @foreach ($links as $link)
                <x-responsive-nav-link :href="route($link['route'])" :active="request()->routeIs(...$link['active'])">
                    {{ $link['label'] }}
                </x-responsive-nav-link>
            @endforeach
        </div>
        <div class="border-t border-slate-200 px-4 py-3 dark:border-slate-800">
            <div class="mb-2 px-3">
                <div class="font-bold text-slate-800 dark:text-slate-100">{{ Auth::user()->name }}</div>
                <div class="text-sm text-slate-500">{{ Auth::user()->email }}</div>
            </div>
            <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">الملف الشخصي</x-responsive-nav-link>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                    تسجيل الخروج
                </x-responsive-nav-link>
            </form>
        </div>
    </div>
</nav>
