@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-xl shadow p-6">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Items Table</h2>
                <p class="text-sm text-gray-500">Data items</p>
            </div>

        </div>
        <form method="GET" action="{{ route('items-staff') }}" class="mb-4">
            <div class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search anything..."
                    class="w-full h-10 px-4 border rounded-lg text-sm focus:outline-none border-gray-300">

                <button type="submit"
                    class="bg-blue-500 text-white px-4 rounded-lg text-sm">
                    Search
                </button>

                <a href="{{ route('items-staff') }}"
                    class="bg-gray-300 px-4 flex items-center rounded-lg text-sm">
                    Reset
                </a>
            </div>
        </form>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">#</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Category</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Name</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Total</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Available</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Lending Total</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($item as $index => $data)
                        <tr class="border-t">
                            <td class="px-4 py-3 text-sm">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 text-sm">{{ $data->category->name }}</td>
                            <td class="px-4 py-3 text-sm">{{ $data['name'] }}</td>
                            <td class="px-4 py-3 text-sm">{{ $data['total'] }}</td>
                            <td class="px-4 py-3 text-sm">{{ $data['available'] }}</td>
                            <td class="px-4 py-3 text-sm">{{ $data['lending_total'] }}</td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>
</div>
@endsection
