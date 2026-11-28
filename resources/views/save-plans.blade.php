<x-app-layout>
    <x-page-header title="خطط الحفظ" :subtitle="'المجلد: ' . $plans->folder">
        <x-slot name="actions">
            <a href="{{ route('folders-save-plans') }}" class="btn-ghost">رجوع للمجلدات</a>
            <a href="{{ route('add-save-plan') }}" class="btn-primary">+ إضافة خطة حفظ</a>
        </x-slot>
    </x-page-header>

    @if ($plans->isNotEmpty())
        {{-- Mobile: cards --}}
        <div class="grid gap-4 md:hidden">
            @foreach ($plans as $plan)
                <article class="card p-4">
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="font-bold text-slate-900 dark:text-white">{{ $plan->name }}</h2>
                        <span class="badge shrink-0 bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">{{ $plan->direction ? 'الفاتحة ← الناس' : 'الناس ← الفاتحة' }}</span>
                    </div>
                    <dl class="mt-3 grid grid-cols-2 gap-x-4 gap-y-2 text-sm">
                        <div class="col-span-2"><dt class="text-slate-500 dark:text-slate-400">الأجزاء</dt><dd class="font-medium">{{ $plan->juzs->pluck('id')->sort()->implode('، ') }}</dd></div>
                        <div><dt class="text-slate-500 dark:text-slate-400">أوجه الحفظ</dt><dd class="font-medium">{{ $plan->save_faces }}</dd></div>
                        <div><dt class="text-slate-500 dark:text-slate-400">أوجه التثبيت</dt><dd class="font-medium">{{ $plan->confirm_faces }}</dd></div>
                        <div><dt class="text-slate-500 dark:text-slate-400">أيام الأسبوع</dt><dd class="font-medium">{{ $plan->days }}</dd></div>
                        <div><dt class="text-slate-500 dark:text-slate-400">تكرار المحفوظ</dt><dd class="font-medium">{{ $plan->is_same ? 'نعم' : 'لا' }}</dd></div>
                    </dl>
                    <x-plan-actions class="mt-4 border-t border-slate-100 pt-3 dark:border-slate-800"
                        :print="route('print-save-plan', ['plan' => $plan->id])"
                        :edit="route('edit-save-plan', ['plan' => $plan->id])"
                        :delete="route('delete-save-plan', ['plan' => $plan->id])" />
                </article>
            @endforeach
        </div>

        {{-- Desktop: table --}}
        <div class="card hidden overflow-hidden md:block">
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th>م</th>
                            <th>اسم الخطة</th>
                            <th>اتجاه الحفظ</th>
                            <th>الأجزاء</th>
                            <th>أوجه الحفظ</th>
                            <th>أوجه التثبيت</th>
                            <th>أيام الأسبوع</th>
                            <th>تكرار المحفوظ؟</th>
                            <th class="text-end">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($plans as $plan)
                            <tr>
                                <td class="text-slate-400">{{ $loop->iteration }}</td>
                                <td class="font-bold text-slate-900 dark:text-white">{{ $plan->name }}</td>
                                <td class="whitespace-nowrap">{{ $plan->direction ? 'من الفاتحة إلى الناس' : 'من الناس إلى الفاتحة' }}</td>
                                <td>{{ $plan->juzs->pluck('id')->sort()->implode('، ') }}</td>
                                <td>{{ $plan->save_faces }}</td>
                                <td>{{ $plan->confirm_faces }}</td>
                                <td>{{ $plan->days }}</td>
                                <td>{{ $plan->is_same ? 'نعم' : 'لا' }}</td>
                                <td>
                                    <x-plan-actions class="justify-end"
                                        :print="route('print-save-plan', ['plan' => $plan->id])"
                                        :edit="route('edit-save-plan', ['plan' => $plan->id])"
                                        :delete="route('delete-save-plan', ['plan' => $plan->id])" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <x-empty-state message="لا توجد خطط قرآنية" :action="route('add-save-plan')" action-label="إضافة خطة حفظ" />
    @endif
</x-app-layout>
