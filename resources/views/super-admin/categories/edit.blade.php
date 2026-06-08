@extends('layouts.app')

@section('content')

<div class="p-6 max-w-3xl mx-auto">

    <div class="mb-6 flex items-center justify-between">

        <h1 class="text-3xl font-bold text-gray-800">
            Edit Category
        </h1>

        <a href="{{ route('super-admin.categories.index') }}"
           class="px-5 py-3 bg-gray-200 rounded-xl">

            Back

        </a>

    </div>

    <form action="{{ route('super-admin.categories.update', $category->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl border shadow-sm p-6">

            {{-- CATEGORY NAME --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Category Name
                </label>

                <input type="text"
                       name="category_name"
                       value="{{ $category->category_name }}"
                       class="w-full border-gray-300 rounded-xl shadow-sm">

            </div>

            {{-- DESCRIPTION --}}
            <div class="mb-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Description
                </label>

                <textarea name="description"
                          rows="5"
                          class="w-full border-gray-300 rounded-xl shadow-sm">{{ $category->description }}</textarea>

            </div>

            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl">

                Update Category

            </button>

        </div>

    </form>

</div>

@endsection