<x-app-layout>
    <x-page-header title="الملف الشخصي" subtitle="إدارة بيانات حسابك وكلمة السر." />

    <div class="grid max-w-3xl gap-6">
        <div class="card p-5 sm:p-8">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="card p-5 sm:p-8">
            @include('profile.partials.update-password-form')
        </div>

        <div class="card border-red-200 p-5 sm:p-8 dark:border-red-900/60">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
