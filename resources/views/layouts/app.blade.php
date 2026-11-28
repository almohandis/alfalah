<!DOCTYPE html>
<html lang="ar" dir="rtl" class="dark">

<head>
    @include('layouts.partials.head')
</head>

<body class="min-h-screen">
    @include('layouts.navigation')

    @if (isset($header))
        <header class="border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
            <div class="mx-auto max-w-6xl px-4 py-5 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
    @endif

    <main class="mx-auto max-w-6xl space-y-6 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        <x-flash />
        {{ $slot }}
    </main>
</body>

</html>
