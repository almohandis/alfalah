{{-- Shared review-plan form. Expects: $folders, $surahs (number => name), $action, $submitLabel, optional $plan --}}
@php
    $plan = $plan ?? null;
    $type = (string) old('type', $plan ? $plan->type : 0);
    $juzOptions = array_combine(range(1, 30), array_map('strval', range(1, 30)));
    $surahOptions = collect($surahs)->mapWithKeys(fn ($name, $number) => [$number => $number . '. ' . $name])->all();
    $selectedJuzs = old('juzs', $plan ? $plan->juzs->pluck('id')->all() : []);
    $selectedSurahs = old('surahs', $plan ? $plan->surahNumbers() : []);
@endphp

<form action="{{ $action }}" method="POST" class="space-y-6" x-data="{ type: @js($type) }">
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
                        لا توجد مجلدات لخطط المراجعة.
                        <a href="{{ route('add-folder') }}" class="font-bold underline">أضف مجلدًا أولاً</a>
                    </div>
                @endif
            </x-field>

            <x-field label="اسم الخطة في الملف" name="juz_text" hint="يظهر في رأس الملف المطبوع.">
                <input id="juz_text" type="text" name="juz_text" class="input" value="{{ old('juz_text', $plan?->juz_text) }}" required>
            </x-field>

            <x-field label="عدد الأيام في الملف" name="day_text">
                <input id="day_text" type="text" name="day_text" class="input" value="{{ old('day_text', $plan?->day_text) }}" required>
            </x-field>

            <x-field label="المراجعة الأسبوعية في الملف" name="face_text" class="sm:col-span-2">
                <input id="face_text" type="text" name="face_text" class="input" value="{{ old('face_text', $plan?->face_text) }}" required>
            </x-field>
        </div>
    </x-card>

    <x-card title="نطاق المراجعة" description="حدد ما تشمله المراجعة.">
        <div class="space-y-5">
            <x-field label="طريقة المراجعة" name="type" hint="اختر المراجعة حسب الأجزاء أو حسب السور" class="sm:max-w-sm">
                <select id="type" name="type" class="input" x-model="type" required>
                    <option value="0" @selected($type === '0')>حسب الأجزاء</option>
                    <option value="1" @selected($type === '1')>حسب السور</option>
                </select>
            </x-field>

            <div x-show="type === '0'" @if ($type !== '0') x-cloak @endif>
                <span class="label">الأجزاء</span>
                <x-chip-select name="juzs" :options="$juzOptions" :selected="$selectedJuzs" />
                @error('juzs')
                    <p class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div x-show="type === '1'" @if ($type !== '1') x-cloak @endif>
                <span class="label">السور</span>
                <x-chip-select name="surahs" :options="$surahOptions" :selected="$selectedSurahs" searchable
                    cols="grid-cols-2 sm:grid-cols-3 lg:grid-cols-5" />
                <p class="hint">تُرتَّب السور في الجدول حسب ترتيب المصحف.</p>
                @error('surahs')
                    <p class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </x-card>

    <x-card title="مقدار المراجعة">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-field label="عدد أوجه المراجعة اليومية" name="review_faces">
                <input id="review_faces" type="number" name="review_faces" class="input" step="0.5" min="0.5" max="1208" inputmode="decimal"
                    value="{{ old('review_faces', $plan?->review_faces ?? 0.5) }}" required>
            </x-field>

            <x-field label="أيام التسميع في الأسبوع" name="days">
                <input id="days" type="number" name="days" class="input" step="1" min="1" max="7" inputmode="numeric"
                    value="{{ old('days', $plan?->days ?? 1) }}" required>
            </x-field>
        </div>
    </x-card>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ url()->previous() }}" class="btn-secondary">إلغاء</a>
        <button type="submit" class="btn-primary sm:min-w-[10rem]">{{ $submitLabel }}</button>
    </div>
</form>
