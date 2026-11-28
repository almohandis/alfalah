@props(['folder', 'count', 'href'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'card group flex items-center gap-4 p-5 transition hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-md dark:hover:border-brand-800']) }}>
    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $folder->type ? 'bg-sky-100 text-sky-700 dark:bg-sky-950/60 dark:text-sky-300' : 'bg-brand-100 text-brand-700 dark:bg-brand-950/60 dark:text-brand-300' }}">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
        </svg>
    </div>
    <div class="min-w-0 flex-1">
        <h2 class="truncate font-bold text-slate-900 dark:text-white">{{ $folder->name }}</h2>
        <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">{{ $count }} خطة</p>
    </div>
    <span class="text-sm font-bold text-brand-700 transition group-hover:-translate-x-1 dark:text-brand-300">عرض الخطط ←</span>
</a>
