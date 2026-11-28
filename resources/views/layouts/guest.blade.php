<!DOCTYPE html>
<html lang="ar" dir="rtl" class="dark">

<head>
    @include('layouts.partials.head')
</head>

<body class="min-h-screen">
    <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-72 bg-gradient-to-b from-brand-500/15 to-transparent dark:from-brand-500/10"></div>

        <div class="absolute end-4 top-4">
            <x-theme-toggle />
        </div>

        <div class="mb-6 flex flex-col items-center gap-3 text-center">
            <img src="{{ asset('logo.jpg') }}" alt="شعار دار الفلاح" class="h-20 w-20 rounded-2xl object-cover shadow-md ring-1 ring-slate-200 dark:ring-slate-800">
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">دار الفلاح</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">نظام خطط الحفظ والمراجعة</p>
        </div>

        <div class="w-full max-w-md space-y-4">
            <x-flash />
            <div class="card p-6 sm:p-8">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>

</html>
