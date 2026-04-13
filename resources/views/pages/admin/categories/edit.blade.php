@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-xl shadow p-6 overflow-visible">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Edit Category Forms</h2>
                <p class="text-sm text-gray-500">
                    Please <span class="text-red-500">fill all</span> input form with right value.
                </p>
            </div>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('categories.update', $selectedCategory->id) }}">
            @csrf
            @method('PUT')


            {{-- Name --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $selectedCategory->name) }}"
                    class="w-full h-11 rounded-lg border border-gray-300 px-4 text-sm focus:outline-none"
                >
            </div>

            {{-- Division --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Divisi PJ</label>

                <div class="relative bg-transparent">
                   <select
                        name="divisipj"
                        id="divisipj"
                        class="shadow-theme-xs h-11 w-full appearance-none rounded-lg border border-gray-300 px-4 pr-11 text-sm focus:outline-none"
                    >


                        <option value="Sarpras"
                            {{ old('divisipj', $selectedCategory->divisipj) == 'Sarpras' ? 'selected' : '' }}>
                            Sarpras
                        </option>

                        <option value="Tatausaha"
                            {{ old('divisipj', $selectedCategory->divisipj) == 'Tatausaha' ? 'selected' : '' }}>
                            Tata Usaha
                        </option>

                        <option value="Tefa"
                            {{ old('divisipj', $selectedCategory->divisipj) == 'Tefa' ? 'selected' : '' }}>
                            Tefa
                        </option>
                    </select>

                    {{-- Arrow --}}
                    <span class="pointer-events-none absolute top-1/2 right-4 -translate-y-1/2 text-gray-500">
                        <svg width="20" height="20" fill="none">
                            <path d="M4.7 7.4L10 12.6L15.3 7.4"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"/>
                        </svg>
                    </span>
                </div>
            </div>

            {{-- Buttons --}}
            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('categories.index') }}"><button type="button"
                    class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300">
                    Cancel
                </button></a>

                <button type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                     Submit
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
