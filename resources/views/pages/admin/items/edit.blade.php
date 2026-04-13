@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-xl shadow p-6 overflow-visible">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Edit Item Forms</h2>
                <p class="text-sm text-gray-500">
                    Please <span class="text-red-500">fill all</span> input form with right value.
                </p>
            </div>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('items.update', $selectedItem->id) }}">
            @csrf
            @method('PUT')

            {{-- Name --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $selectedItem->name) }}"
                    class="w-full h-11 rounded-lg border px-4 text-sm focus:outline-none
                    @error('name') border-red-500 @else border-gray-300 @enderror"
                >
                @error('name')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Category --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>

                <div class="relative bg-transparent">
                    <select
                        name="kategori_id"
                        id="kategori_id"
                        class="h-11 w-full appearance-none rounded-lg border px-4 pr-11 text-sm focus:outline-none
                        @error('kategori_id') border-red-500 @else border-gray-300 @enderror"
                    >


                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}"
                                {{ old('kategori_id', $selectedItem->kategori_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>

                    <span class="pointer-events-none absolute top-1/2 right-4 -translate-y-1/2 text-gray-500">
                        ▼
                    </span>
                </div>

                @error('kategori_id')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Total --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Total</label>
                <input type="number"
                    name="total"
                    id="total"
                    value="{{ old('total', $selectedItem->total) }}"
                    class="w-full h-11 rounded-lg border px-4 text-sm focus:outline-none
                    @error('total') border-red-500 @else border-gray-300 @enderror"
                >
                @error('total')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Broke item --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    New Broke Item (currently: {{ $selectedItem->repair }})
                </label>

                <input type="number"
                    name="repair"
                    id="repair"
                    value="{{ old('repair', $selectedItem->repair) }}"
                    class="w-full h-11 rounded-lg border px-4 text-sm focus:outline-none
                    @error('repair') border-red-500 @else border-gray-300 @enderror"
                >

                @error('repair')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Buttons --}}
            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('items.index') }}">
                    <button type="button"
                    class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300">
                    Cancel
                </button>
                </a>

                <button type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                    + Add
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
