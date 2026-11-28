<x-app-layout>
    <x-page-header title="خطط الحفظ" subtitle="اختر مجلدًا لعرض خططه.">
        <x-slot name="actions">
            <a href="{{ route('add-save-plan') }}" class="btn-primary">+ إضافة خطة حفظ</a>
        </x-slot>
    </x-page-header>

    @if ($folders->isNotEmpty())
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($folders as $folder)
                <x-folder-card :folder="$folder" :count="$folder->save_plans_count" :href="route('save-plans', ['folder' => $folder->id])" />
            @endforeach
        </div>
    @else
        <x-empty-state message="لا توجد مجلدات لخطط الحفظ" :action="route('add-folder')" action-label="إضافة مجلد" />
    @endif
</x-app-layout>
