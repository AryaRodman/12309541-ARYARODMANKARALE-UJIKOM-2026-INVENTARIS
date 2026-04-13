@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-xl shadow p-6">

        {{-- Header --}}
        <div class="flex gap-2">
            <form method="GET" action="{{ route('lendings.index') }}">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search lending..."
                    class="border px-3 py-2 rounded-lg text-sm w-64"
                >
            </form>

            <a href="{{ route('export-lending') }}">
                <button class="bg-green-500 text-white px-4 py-2 rounded-lg text-sm">
                    Export Excel
                </button>
            </a>

            <a href="{{ route('lendings.create') }}">
                <button class="bg-blue-500 text-white px-4 py-2 rounded-lg text-sm">
                    + Add
                </button>
            </a>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">#</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Item</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Total</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Name</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Ket</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Date</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Returned</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Edited by</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($lending as $index => $item)
                        <tr class="border-t">
                            <td class="px-4 py-3 text-sm">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 text-sm">{{ $item->item->name }}</td>
                            <td class="px-4 py-3 text-sm">{{ $item['total'] }}</td>
                            <td class="px-4 py-3 text-sm">{{ $item['name'] }}</td>
                            <td class="px-4 py-3 text-sm">{{ $item['ket'] }}</td>
                            <td class="px-4 py-3 text-sm">{{ \Carbon\Carbon::parse($item['date'])->format('d M Y H:i') }}</td>

                            <td class="px-4 py-3 text-sm">
                                @if (!$item->returned)
                                    <span style="color: orange">
                                        Not Returned
                                    </span>
                                @else
                                    <span style="color: green">
                                        {{ \Carbon\Carbon::parse($item->returned)->format('d M Y H:i') }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">{{ $item['edited_by'] }}</td>
                            <td class="">
                               @if (!$item->returned)
                                    <form action="{{ route('lendings.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button class="bg-sky-500 text-white w-full px-4 py-2 rounded-lg text-sm">
                                            Returned
                                        </button>
                                    </form>
                                @else
                                <form method="POST" action="{{ route('lendings.destroy', $item->id)}} onsubmit="return confirm('Yakin hapus?')"">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-500 text-white w-full px-4 py-2 rounded-lg text-sm">
                                        Delete
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>
</div>
@endsection
