<x-app-layout>
    <x-page-header title="تعديل مجلد" :subtitle="$folder->name" />

    @include('folders.form', [
        'action' => route('update-folder', ['folder' => $folder->id]),
        'submitLabel' => 'حفظ التعديلات',
    ])
</x-app-layout>
