@if (session('success') || $errors->any())
    <div {{ $attributes->merge(['class' => 'space-y-3']) }}>
        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition role="status"
                class="flex items-start gap-3 rounded-2xl border border-brand-200 bg-brand-50 p-4 text-brand-800 dark:border-brand-900 dark:bg-brand-950/60 dark:text-brand-200">
                <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                </svg>
                <p class="flex-1 text-sm font-medium">{{ session('success') }}</p>
                <button type="button" x-on:click="show = false" class="text-current opacity-60 hover:opacity-100" aria-label="إغلاق">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <div x-data="{ show: true }" x-show="show" x-transition role="alert"
                class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-800 dark:border-red-900 dark:bg-red-950/60 dark:text-red-200">
                <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                </svg>
                <ul class="flex-1 space-y-1 text-sm font-medium">
                    @foreach (array_unique($errors->all()) as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" x-on:click="show = false" class="text-current opacity-60 hover:opacity-100" aria-label="إغلاق">&times;</button>
            </div>
        @endif
    </div>
@endif
