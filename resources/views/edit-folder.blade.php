<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            تعديل المجلد
        </h2>
    </x-slot>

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
                    <form action="{{ route('update-folder', ['folder' => $folder->id]) }}" method="POST">
                        @csrf
                        <div>اسم المجلد: <input type="text" name="name" value="{{ $folder->name }}" required>
                        </div>
                        <div>نوع المجلد: <select name="type" required>
                                <option value="0" @selected($folder->type == 0)>حفظ</option>
                                <option value="1" @selected($folder->type == 1)>مراجعة</option>
                            </select>
                        </div>
                        <div style="margin-top: 5px">
                            <input type="submit" value="حفظ التعديلات">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
