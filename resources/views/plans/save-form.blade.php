{{-- Shared save-plan form. Expects: $folders, $action, $submitLabel, optional $plan --}}
@php
    $plan = $plan ?? null;
    $juzOptions = array_combine(range(1, 30), array_map('strval', range(1, 30)));
    $selectedJuzs = old('juzs', $plan ? $plan->juzs->pluck('id')->all() : []);
    $direction = (string) old('direction', $plan ? (int) $plan->direction : 1);
@endphp

<form action="{{ $action }}" method="POST" class="space-y-6" x-data="{ direction: @js($direction) }">
    @csrf

    <x-card title="بيانات الخطة" description="الاسم الذي يظهر في الموقع والنصوص التي تظهر في الملف المطبوع.">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-field label="اسم الخطة على الموقع" name="name">
                <input id="name" type="text" name="name" class="input" value="{{ old('name', $plan?->name) }}" required>
            </x-field>

            <x-field label="المجلد" name="folder_id">
                @if ($folders->isNotEmpty())
                    <select id="folder_id" name="folder_id" class="input" required>
                        @foreach ($folders as $folder)
                            <option value="{{ $folder->id }}" @selected((string) old('folder_id', $plan?->folder_id) === (string) $folder->id)>{{ $folder->name }}</option>
                        @endforeach
                    </select>
                @else
                    <div class="rounded-xl border border-dashed border-amber-300 bg-amber-50 p-3 text-sm text-amber-800 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-200">
                        لا توجد مجلدات لخطط الحفظ.
                        <a href="{{ route('add-folder') }}" class="font-bold underline">أضف مجلدًا أولاً</a>
                    </div>
                @endif
            </x-field>

            <x-field label="اسم الخطة في الملف" name="juz_text" hint="يظهر بجانب «الجزء» في رأس الملف المطبوع.">
                <input id="juz_text" type="text" name="juz_text" class="input" value="{{ old('juz_text', $plan?->juz_text) }}" required>
            </x-field>

            <x-field label="عدد الأيام في الملف" name="day_text">
                <input id="day_text" type="text" name="day_text" class="input" value="{{ old('day_text', $plan?->day_text) }}" required>
            </x-field>

            <x-field label="المحفوظ الأسبوعي في الملف" name="face_text" class="sm:col-span-2">
                <input id="face_text" type="text" name="face_text" class="input" value="{{ old('face_text', $plan?->face_text) }}" required>
            </x-field>
        </div>
    </x-card>

    <x-card title="الأجزاء والاتجاه" description="اختر جزءًا أو أكثر واتجاه الحفظ.">
        <div class="space-y-5">
            <x-field label="اتجاه الحفظ" name="direction" class="sm:max-w-sm">
                <select id="direction" name="direction" class="input" x-model="direction" required>
                    <option value="1" @selected($direction === '1')>من الفاتحة إلى الناس</option>
                    <option value="0" @selected($direction === '0')>من الناس إلى الفاتحة</option>
                </select>
            </x-field>

            <div>
                <span class="label">الأجزاء</span>
                <x-chip-select name="juzs" :options="$juzOptions" :selected="$selectedJuzs" />
                <p class="hint">يتم ترتيب الأجزاء حسب اتجاه الحفظ المختار.</p>
                <div x-show="direction === '0'" x-cloak
                    class="mt-3 flex items-start gap-2 rounded-xl border border-sky-200 bg-sky-50 p-3 text-sm text-sky-800 dark:border-sky-900 dark:bg-sky-950/40 dark:text-sky-200">
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                    </svg>
                    <span>في اتجاه الحفظ من الناس إلى الفاتحة يجب أن تحتوي الأجزاء المختارة على سور كاملة</span>
                </div>
                @error('juzs')
                    <p class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </x-card>

    <x-card title="مقدار الحفظ">
        <div class="grid gap-5 sm:grid-cols-3">
            <x-field label="عدد أوجه الحفظ اليومي" name="save_faces">
                <input id="save_faces" type="number" name="save_faces" class="input" step="0.5" min="0.5" max="1208" inputmode="decimal"
                    value="{{ old('save_faces', $plan?->save_faces ?? 0.5) }}" required>
            </x-field>

            <x-field label="عدد أوجه التثبيت (إن وجد)" name="confirm_faces" hint="اتركه ٠ إذا لم يكن هناك تثبيت.">
                <input id="confirm_faces" type="number" name="confirm_faces" class="input" step="0.5" min="0" max="1208" inputmode="decimal"
                    value="{{ old('confirm_faces', $plan?->confirm_faces ?? 0) }}">
            </x-field>

            <x-field label="أيام التسميع في الأسبوع" name="days">
                <input id="days" type="number" name="days" class="input" step="1" min="1" max="7" inputmode="numeric"
                    value="{{ old('days', $plan?->days ?? 1) }}" required>
            </x-field>
        </div>

        <label class="mt-5 flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3.5 transition hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800/60">
            <input type="checkbox" name="is_same" value="1" class="h-5 w-5 rounded border-slate-300 text-brand-600 focus:ring-brand-500 dark:border-slate-600 dark:bg-slate-800"
                @checked(old('is_same', $plan?->is_same))>
            <span class="text-sm font-medium">تكرار مقدار الحفظ نفسه في الأسبوع الواحد</span>
        </label>
    </x-card>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ url()->previous() }}" class="btn-secondary">إلغاء</a>
        <button type="submit" class="btn-primary sm:min-w-[10rem]">{{ $submitLabel }}</button>
    </div>
</form>
