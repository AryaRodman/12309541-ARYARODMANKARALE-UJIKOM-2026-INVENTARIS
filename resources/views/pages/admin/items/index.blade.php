
@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-xl shadow p-6">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Items Table</h2>
                <p class="text-sm text-gray-500">Add, delete, update items</p>
            </div>

           <div>
                <a href="{{ route('export-items') }}">
                    <button class="bg-green-500  text-white px-4 py-2 rounded-lg text-sm">
                    Export Excel
                </button>
                </a>
                <a href="{{ route('items.create') }}"><button class="bg-blue-500  text-white px-4 py-2 rounded-lg text-sm">
                    + Add
                </button></a>
           </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <form method="GET" action="{{ route('items.index') }}" class="flex gap-2">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search anything..."
                    class="border px-3 py-2 rounded-lg text-sm w-64"
                >
                <button class="bg-gray-500 text-white px-4 py-2 rounded-lg text-sm">
                    Search
                </button>
            </form>
            <table class="w-full border border-gray-200 rounded-lg">
                <thead class="bg-gray-100">
                   <tr>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">#</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Category</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Name</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Total</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Repair</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Lending</th>
                        <th colspan="2" class="px-4 py-3 text-left text-sm font-medium text-gray-600">Action</th>
                    </tr>
                </thead>

                <tbody>



                     @foreach ($item as $index => $data)
                        <tr class="border-t">
                            <td class="px-4 py-3 text-sm">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 text-sm">{{ $data->category->name }}</td>
                            <td class="px-4 py-3 text-sm">{{ $data['name'] }}</td>
                            <td class="px-4 py-3 text-sm">{{ $data['total'] }}</td>
                            <td class="px-4 py-3 text-sm">{{ $data['repair'] }}</td>
                            <td class="px-4 py-3 text-sm">
                                @if($data->lending_total > 0)
                                    <a href="{{ route('items.lending', $data->id) }}"
                                    class="text-blue-600 hover:underline font-semibold">
                                        {{ $data->lending_total }}
                                    </a>
                                @else
                                    <span class="text-gray-500">{{ $data->lending_total }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('items.edit', $data->id) }}"><button class="bg-sky-500 text-white px-4 py-2 rounded-lg text-sm">
                                    Edit
                                </button></a>

                            </td>
                            <td class="px-4 py-3">
                                 <form action="{{ route('items.destroy', $data->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm" onclick="return confirm('Are you sure you want to delete this item?')">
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
