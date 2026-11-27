<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark: text-gray-100">
                    <form method="POST" action={{route('admin.postaddcategory')}}>
                        @csrf
                        <input type="text"
                        name="category_name"
                        placeholder="Category Name"
                        required
                        >
                        <input style="background-color: green; color:white; padding:8px" type="submit"
                        name="submit"
                        value="Add category"
                        >
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
