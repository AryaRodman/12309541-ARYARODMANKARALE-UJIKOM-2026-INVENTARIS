@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-xl shadow p-6">

      

        {{-- Header --}}
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Categories Table</h2>
                <p class="text-sm text-gray-500">Add, delete, update categories</p>
            </div>

            <div class="flex gap-2">
            <form method="GET" action="{{ route('categories.index') }}">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search category..."
                    class="border px-3 py-2 rounded-lg text-sm w-64"
                >
            </form>

    <a href="{{ route('categories.create') }}">
        <button class="bg-blue-500 text-white px-4 py-2 rounded-lg text-sm">
            + Add
        </button>
    </a>
</div>
            </button></a>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">#</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Name</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Division PJ</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Total Items</th>
                        <th colspan="2" class="px-4 py-3 text-left text-sm font-medium text-gray-600">Action</th>
                    </tr>
                </thead>

                <tbody>


                    @foreach ($category as $index => $category)
                        <tr class="border-t">
                            <td class="px-4 py-3 text-sm">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 text-sm">{{ $category['name'] }}</td>
                            <td class="px-4 py-3 text-sm">{{ $category['divisipj'] }}</td>
                            <td class="px-4 py-3 text-sm">
                                {{ $category->items_count }}
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('categories.edit', $category->id) }}"><button class="bg-sky-500 text-white px-4 py-2 rounded-lg text-sm">
                                    Edit
                                </button></a>
                            </td>
                            <td class="px-4 py-3">
                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm" onclick="return confirm('Are you sure you want to delete this category?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>
</div>
@endsection
