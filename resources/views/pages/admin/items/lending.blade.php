@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-xl shadow p-6">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Lending Table</h2>
                <p class="text-sm text-gray-500">Data of lendings</p>
            </div>

           <div>
                <a href="{{ route('items.index') }}">
                    <button class="bg-gray-500 text-white px-4 py-2 rounded-lg text-sm">
                    Back
                </button>
                </a>
           </div>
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
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Ket.</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Date</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Returned</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Edited by</th>
                    </tr>
                </thead>

                <tbody>
                @foreach ($lendings as $index => $lend)
                    <tr class="border-t">
                        <td class="px-4 py-3 text-sm">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 text-sm">{{ $item->name }}</td>
                        <td class="px-4 py-3 text-sm">{{ $lend->total }}</td>
                        <td class="px-4 py-3 text-sm">{{ $lend->name }}</td>
                        <td class="px-4 py-3 text-sm">{{ $lend->ket ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm">{{ $lend->created_at->format('d F Y') }}</td>
                        <td class="px-4 py-3 text-sm">
                            {{ $lend->returned ? 'Returned' : 'Not Returned' }}
                        </td>
                        <td class="px-4 py-3 text-sm">
                            {{ $lend->edited_by ?? '-' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>

            </table>
        </div>

    </div>
</div>
@endsection
