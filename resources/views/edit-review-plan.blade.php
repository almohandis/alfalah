<x-app-layout>
    <x-page-header title="تعديل خطة مراجعة" :subtitle="$plan->name">
        <x-slot name="actions">
            <a href="{{ route('print-review-plan', ['plan' => $plan->id]) }}" target="_blank" class="btn-secondary">طباعة</a>
        </x-slot>
    </x-page-header>

    @include('plans.review-form', [
        'action' => route('update-review-plan', ['plan' => $plan->id]),
        'submitLabel' => 'حفظ التعديلات',
    ])
</x-app-layout>
