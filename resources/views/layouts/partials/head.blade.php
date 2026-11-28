<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="color-scheme" content="dark light">

<title>{{ isset($title) ? $title . ' | ' : '' }}دار الفلاح</title>

{{-- Apply the saved theme before first paint (default: dark) --}}
<script>
    (function () {
        var theme = 'dark';
        try { theme = localStorage.getItem('theme') || 'dark'; } catch (e) {}
        document.documentElement.classList.toggle('dark', theme === 'dark');
    })();
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">

<script src="https://cdn.tailwindcss.com/3.4.16?plugins=forms"></script>
<script>
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Tajawal', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                },
                colors: {
                    brand: {
                        50: '#ecfdf5', 100: '#d1fae5', 200: '#a7f3d0', 300: '#6ee7b7', 400: '#34d399',
                        500: '#10b981', 600: '#059669', 700: '#047857', 800: '#065f46', 900: '#064e3b', 950: '#022c22',
                    },
                },
            },
        },
    };
</script>
<style type="text/tailwindcss">
    @layer base {
        html { -webkit-tap-highlight-color: transparent; }
        body { @apply bg-slate-100 text-slate-800 dark:bg-slate-950 dark:text-slate-100 font-sans antialiased; }
        [x-cloak] { display: none !important; }
    }
    @layer components {
        .card { @apply rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900; }
        .input { @apply block w-full rounded-xl border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-brand-500 focus:ring-brand-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500; }
        [dir="rtl"] select.input { background-position: left 0.75rem center; padding-left: 2.5rem; padding-right: 0.875rem; }
        .label { @apply mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300; }
        .hint { @apply mt-1.5 text-xs leading-relaxed text-slate-500 dark:text-slate-400; }
        .btn { @apply inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-offset-white disabled:cursor-not-allowed disabled:opacity-50 dark:focus-visible:ring-offset-slate-900; }
        .btn-primary { @apply btn bg-brand-600 text-white shadow-sm hover:bg-brand-700 focus-visible:ring-brand-500; }
        .btn-secondary { @apply btn border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 focus-visible:ring-slate-400 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700; }
        .btn-danger { @apply btn bg-red-600 text-white hover:bg-red-700 focus-visible:ring-red-500; }
        .btn-ghost { @apply btn text-slate-600 hover:bg-slate-100 focus-visible:ring-slate-400 dark:text-slate-300 dark:hover:bg-slate-800; }
        .btn-sm { @apply px-3 py-1.5 text-xs rounded-lg; }
        .badge { @apply inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-bold; }
        .table-base { @apply w-full text-sm; }
        .table-base th { @apply bg-slate-50 px-4 py-3 text-start text-xs font-bold text-slate-500 dark:bg-slate-800/60 dark:text-slate-400; }
        .table-base td { @apply border-t border-slate-100 px-4 py-3 align-middle dark:border-slate-800; }
        .table-base tbody tr { @apply transition hover:bg-slate-50 dark:hover:bg-slate-800/40; }
    }
</style>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
