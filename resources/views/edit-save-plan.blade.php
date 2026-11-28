<x-app-layout>
    <x-page-header title="تعديل خطة حفظ" :subtitle="$plan->name">
        <x-slot name="actions">
            <a href="{{ route('print-save-plan', ['plan' => $plan->id]) }}" target="_blank" class="btn-secondary">طباعة</a>
        </x-slot>
    </x-page-header>

    @include('plans.save-form', [
        'action' => route('update-save-plan', ['plan' => $plan->id]),
        'submitLabel' => 'حفظ التعديلات',
    ])
</x-app-layout>
