@extends('layouts.app')

@section('content')

<div class="p-6 max-w-3xl mx-auto">

    <div class="mb-6">

        <h1 class="text-3xl font-bold text-gray-800">
            Add Category
        </h1>

    </div>

    <form action="{{ route('super-admin.categories.store') }}"
          method="POST">

        @csrf

        <div class="bg-white rounded-2xl border shadow-sm p-6">

            {{-- CATEGORY NAME --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Category Name
                </label>

                <input type="text"
                       name="category_name"
                       class="w-full border-gray-300 rounded-xl shadow-sm">

            </div>

            {{-- DESCRIPTION --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Description
                </label>

                <textarea name="description"
                          rows="5"
                          class="w-full border-gray-300 rounded-xl shadow-sm"></textarea>

            </div>

            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl">

                Save Category

            </button>

        </div>

    </form>

</div>

@endsection