@props(['edit', 'delete', 'print' => null, 'confirm' => 'هل أنت متأكد من حذف الخطة؟'])

<div {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-2']) }}>
    @if ($print)
        <a href="{{ $print }}" target="_blank" class="btn-primary btn-sm">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V3h12v6M6 18H4a1 1 0 01-1-1v-6a2 2 0 012-2h14a2 2 0 012 2v6a1 1 0 01-1 1h-2M6 14h12v7H6z" />
            </svg>
            طباعة
        </a>
    @endif
    <a href="{{ $edit }}" class="btn-secondary btn-sm">تعديل</a>
    <form action="{{ $delete }}" method="POST" onsubmit="return confirm(@js($confirm))">
        @csrf
        <button type="submit" class="btn-sm btn text-red-600 hover:bg-red-50 focus-visible:ring-red-500 dark:text-red-400 dark:hover:bg-red-950/40">حذف</button>
    </form>
</div>
