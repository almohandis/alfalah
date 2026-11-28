@props(['message', 'action' => null, 'actionLabel' => null])

<div {{ $attributes->merge(['class' => 'card flex flex-col items-center justify-center gap-4 px-6 py-14 text-center']) }}>
    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-500">
        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
        </svg>
    </div>
    <p class="text-slate-600 dark:text-slate-300">{{ $message }}</p>
    @if ($action)
        <a href="{{ $action }}" class="btn-primary">{{ $actionLabel }}</a>
    @endif
</div>
