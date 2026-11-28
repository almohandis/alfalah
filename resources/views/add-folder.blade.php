<x-app-layout>
    <x-page-header title="إضافة مجلد" subtitle="المجلدات تنظم خطط الحفظ والمراجعة حسب الحلقات أو المستويات." />

    @include('folders.form', [
        'action' => route('create-folder'),
        'submitLabel' => 'إضافة المجلد',
    ])
</x-app-layout>
