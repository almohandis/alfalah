<x-app-layout>
    <x-page-header title="إضافة خطة مراجعة" subtitle="أنشئ جدول مراجعة حسب الأجزاء أو حسب السور." />

    @include('plans.review-form', [
        'action' => route('create-review-plan'),
        'submitLabel' => 'إضافة الخطة',
    ])
</x-app-layout>
