{{-- Shared folder form. Expects: $action, $submitLabel, optional $folder --}}
@php
    $folder = $folder ?? null;
    $type = (string) old('type', $folder ? $folder->type : 0);
@endphp

<form action="{{ $action }}" method="POST" class="max-w-xl space-y-6">
    @csrf
    <x-card>
        <div class="space-y-5">
            <x-field label="اسم المجلد" name="name">
                <input id="name" type="text" name="name" class="input" value="{{ old('name', $folder?->name) }}" required autofocus>
            </x-field>

            <fieldset>
                <legend class="label">نوع المجلد</legend>
                <div class="grid grid-cols-2 gap-3">
                    @foreach (['0' => ['حفظ', 'يحتوي على خطط الحفظ'], '1' => ['مراجعة', 'يحتوي على خطط المراجعة']] as $value => [$label, $desc])
                        <label class="flex cursor-pointer flex-col gap-1 rounded-xl border border-slate-200 p-4 transition hover:border-brand-400 has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50 has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-brand-500 dark:border-slate-700 dark:has-[:checked]:border-brand-500 dark:has-[:checked]:bg-brand-950/50">
                            <input type="radio" name="type" value="{{ $value }}" class="sr-only" @checked($type === (string) $value) required>
                            <span class="font-bold">{{ $label }}</span>
                            <span class="text-xs text-slate-500 dark:text-slate-400">{{ $desc }}</span>
                        </label>
                    @endforeach
                </div>
                <p class="hint">لا يمكن تغيير نوع مجلد يحتوي على خطط.</p>
            </fieldset>
        </div>
    </x-card>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('folders') }}" class="btn-secondary">إلغاء</a>
        <button type="submit" class="btn-primary sm:min-w-[10rem]">{{ $submitLabel }}</button>
    </div>
</form>
