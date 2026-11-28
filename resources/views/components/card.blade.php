@props(['title' => null, 'description' => null])

<section {{ $attributes->merge(['class' => 'card']) }}>
    @if ($title)
        <header class="border-b border-slate-100 px-5 py-4 sm:px-6 dark:border-slate-800">
            <h2 class="text-base font-bold text-slate-900 dark:text-white">{{ $title }}</h2>
            @if ($description)
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $description }}</p>
            @endif
        </header>
    @endif
    <div class="p-5 sm:p-6">
        {{ $slot }}
    </div>
</section>
