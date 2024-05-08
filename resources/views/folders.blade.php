<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            المجلدات
        </h2>
    </x-slot>
    <style>
        table,
        th,
        td {
            border: 1px solid #504646;
            text-align: center;
            padding: 3px;
        }
    </style>

    <div class="flex mt-2">
        @if ($errors->any())
            <div class="bg-red-500 mx-auto my-0.5 rounded px-3 py-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li class="text-white">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    @if (session('success'))
        <div class="flex mt-2">
            <div class="bg-green-900 mx-auto my-0.5 rounded px-3 py-4">
                <p class="text-white">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if ($folders->isNotEmpty())
                        <table>
                            <tr>
                                <th>م</th>
                                <th>اسم المجلد</th>
                                <th>نوع المجلد</th>
                                <th>تعديل</th>
                                <th>حذف</th>
                            </tr>
                            @foreach ($folders as $folder)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $folder->name }}</td>
                                    @if ($folder->type == 1)
                                        <td>مراجعة</td>
                                    @else
                                        <td>حفظ</td>
                                    @endif
                                    <td><a class="underline underline-offset-8 mx-2"
                                            href="{{ route('edit-folder', ['folder' => $folder->id]) }}">تعديل</a></td>
                                    <td class="flex">
                                        <form action="{{ route('delete-folder', ['folder' => $folder->id]) }}"
                                            method="POST">
                                            <input type="submit" class="bg-red-500 py-1 px-4 rounded mx-2"
                                                style="background-color: #ef4444 !important; cursor: pointer"
                                                value="حذف">
                                            @csrf
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    @else
                        <div>لا توجد مجلدات</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
