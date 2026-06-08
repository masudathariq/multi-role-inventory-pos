@extends('layouts.app')

@section('content')

<div class="p-6 max-w-4xl mx-auto">

    <div class="flex items-center justify-between mb-6">

        <div>

            <h1 class="text-3xl font-bold text-gray-800">
                Category Detail
            </h1>

        </div>

        <a href="{{ route('super-admin.categories.index') }}"
           class="px-5 py-3 bg-gray-200 rounded-xl">

            Back

        </a>

    </div>

    <div class="bg-white rounded-2xl border shadow-sm p-6">

        <div class="mb-6">

            <p class="text-sm text-gray-500 mb-2">
                Category Name
            </p>

            <h2 class="text-2xl font-bold text-gray-800">

                {{ $category->category_name }}

            </h2>

        </div>

        <div>

            <p class="text-sm text-gray-500 mb-2">
                Description
            </p>

            <p class="text-gray-700 leading-relaxed">

                {{ $category->description ?? 'No description available.' }}

            </p>

        </div>

    </div>

</div>

@endsection