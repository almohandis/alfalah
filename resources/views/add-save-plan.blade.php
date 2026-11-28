<x-app-layout>
    <x-page-header title="إضافة خطة حفظ" subtitle="أنشئ جدول حفظ لجزء أو عدة أجزاء." />

    @include('plans.save-form', [
        'action' => route('create-save-plan'),
        'submitLabel' => 'إضافة الخطة',
    ])
</x-app-layout>
