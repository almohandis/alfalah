@props(['active'])

@php
$classes = ($active ?? false)
    ? 'block w-full rounded-xl bg-brand-50 px-3 py-2.5 text-start text-base font-bold text-brand-700 dark:bg-brand-900/40 dark:text-brand-300'
    : 'block w-full rounded-xl px-3 py-2.5 text-start text-base font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} @if ($active ?? false) aria-current="page" @endif>
    {{ $slot }}
</a>
