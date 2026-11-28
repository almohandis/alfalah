@props([
    'name',
    'options' => [],
    'selected' => [],
    'searchable' => false,
    'searchPlaceholder' => 'ابحث عن سورة',
    'cols' => 'grid-cols-5 sm:grid-cols-6 md:grid-cols-10',
])

@php
    $selected = array_map('strval', (array) $selected);
@endphp

<div x-data="{
        selected: @js($selected),
        query: '',
        normalize(text) {
            return text.replace(/[ً-ْٰـ]/g, '')
                .replace(/[أإآٱ]/g, 'ا').replace(/ة/g, 'ه').replace(/ى/g, 'ي').trim();
        },
        matches(label) {
            const q = this.normalize(this.query);
            return q === '' || this.normalize(label).includes(q);
        },
        selectVisible() {
            this.$refs.grid.querySelectorAll('input[type=checkbox]').forEach((box) => {
                if (this.matches(box.dataset.label) && !this.selected.includes(box.value)) this.selected.push(box.value);
            });
        },
    }" {{ $attributes->merge(['class' => 'space-y-3']) }}>

    <div class="flex flex-wrap items-center gap-2">
        @if ($searchable)
            <div class="relative w-full sm:w-64">
                <svg class="pointer-events-none absolute inset-y-0 start-3 my-auto h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0z" />
                </svg>
                <input type="search" x-model="query" class="input ps-9" placeholder="{{ $searchPlaceholder }}" aria-label="{{ $searchPlaceholder }}">
            </div>
        @endif
        <span class="badge bg-brand-100 text-brand-800 dark:bg-brand-900/60 dark:text-brand-200">
            المختار: <span class="ms-1" x-text="selected.length">{{ count($selected) }}</span>
        </span>
        <div class="ms-auto flex gap-1">
            <button type="button" class="btn-ghost btn-sm" x-on:click="selectVisible()">تحديد الكل</button>
            <button type="button" class="btn-ghost btn-sm" x-on:click="selected = []">إلغاء التحديد</button>
        </div>
    </div>

    <div x-ref="grid" class="grid gap-2 {{ $cols }}">
        @foreach ($options as $value => $label)
            <label x-show="matches(@js((string) $label))"
                class="group relative flex min-h-[2.75rem] cursor-pointer select-none items-center justify-center rounded-xl border border-slate-200 bg-white px-2 py-2 text-center text-sm font-medium text-slate-700 transition hover:border-brand-400 has-[:checked]:border-brand-600 has-[:checked]:bg-brand-600 has-[:checked]:text-white has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-brand-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:has-[:checked]:border-brand-500 dark:has-[:checked]:bg-brand-600">
                <input type="checkbox" name="{{ $name }}[]" value="{{ $value }}" data-label="{{ $label }}"
                    x-model="selected" class="sr-only" @checked(in_array((string) $value, $selected, true))>
                <span>{{ $label }}</span>
            </label>
        @endforeach
    </div>
</div>
