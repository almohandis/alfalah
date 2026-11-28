<x-app-layout>
    <x-page-header title="المجلدات" subtitle="إدارة مجلدات الحفظ والمراجعة.">
        <x-slot name="actions">
            <a href="{{ route('add-folder') }}" class="btn-primary">+ إضافة مجلد</a>
        </x-slot>
    </x-page-header>

    @if ($folders->isNotEmpty())
        <div class="card divide-y divide-slate-100 overflow-hidden dark:divide-slate-800">
            @foreach ($folders as $folder)
                @php $count = $folder->type ? $folder->review_plans_count : $folder->save_plans_count; @endphp
                <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:px-6">
                    <div class="flex min-w-0 flex-1 items-center gap-3">
                        <span class="badge shrink-0 {{ $folder->type ? 'bg-sky-100 text-sky-800 dark:bg-sky-950/60 dark:text-sky-300' : 'bg-brand-100 text-brand-800 dark:bg-brand-950/60 dark:text-brand-300' }}">
                            {{ $folder->type ? 'مراجعة' : 'حفظ' }}
                        </span>
                        <a href="{{ $folder->type ? route('review-plans', ['folder' => $folder->id]) : route('save-plans', ['folder' => $folder->id]) }}"
                            class="truncate font-bold text-slate-900 hover:text-brand-700 dark:text-white dark:hover:text-brand-300">{{ $folder->name }}</a>
                        <span class="shrink-0 text-sm text-slate-500 dark:text-slate-400">{{ $count }} خطة</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('edit-folder', ['folder' => $folder->id]) }}" class="btn-secondary btn-sm">تعديل</a>
                        <form action="{{ route('delete-folder', ['folder' => $folder->id]) }}" method="POST"
                            onsubmit="return confirm('هل أنت متأكد من حذف المجلد؟')">
                            @csrf
                            <button type="submit" class="btn-sm btn text-red-600 hover:bg-red-50 focus-visible:ring-red-500 disabled:hover:bg-transparent dark:text-red-400 dark:hover:bg-red-950/40"
                                @if ($count > 0) disabled title="لا يمكن حذف مجلد يحتوي على خطط" @endif>حذف</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <x-empty-state message="لا توجد مجلدات" :action="route('add-folder')" action-label="إضافة مجلد" />
    @endif
</x-app-layout>
