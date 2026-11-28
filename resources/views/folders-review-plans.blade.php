<x-app-layout>
    <x-page-header title="خطط المراجعة" subtitle="اختر مجلدًا لعرض خططه.">
        <x-slot name="actions">
            <a href="{{ route('add-review-plan') }}" class="btn-primary">+ إضافة خطة مراجعة</a>
        </x-slot>
    </x-page-header>

    @if ($folders->isNotEmpty())
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($folders as $folder)
                <x-folder-card :folder="$folder" :count="$folder->review_plans_count" :href="route('review-plans', ['folder' => $folder->id])" />
            @endforeach
        </div>
    @else
        <x-empty-state message="لا توجد مجلدات لخطط المراجعة" :action="route('add-folder')" action-label="إضافة مجلد" />
    @endif
</x-app-layout>
