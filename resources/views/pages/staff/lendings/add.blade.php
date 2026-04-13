@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-xl shadow p-6 overflow-visible">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Lending Forms</h2>
                <p class="text-sm text-gray-500">
                    Please <span class="text-red-500">fill all</span> input form with right value.
                </p>
            </div>
        </div>
        @if(session('error'))
            <div class="bg-red-100 text-red-600 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('lendings.store') }}">
            @csrf

            {{-- Name --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input type="text"
                    name="name"
                    id="name"
                    class="w-full h-11 rounded-lg border px-4 text-sm focus:outline-none
                    @error('name') border-red-500 @else border-gray-300 @enderror"
                >
                @error('name')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

           {{-- Items Dynamic --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Items</label>

                <div id="items-wrapper">
                    <div class="item-row flex gap-2 mb-2">
                        <select name="item_id[]"
                            class="w-full h-11 rounded-lg border px-4 text-sm">
                            <option value="">Select Items</option>
                            @foreach ($item as $data)
                                <option value="{{ $data->id }}">{{ $data->name }}</option>
                            @endforeach
                        </select>


                        <input type="number" name="total[]"
                            placeholder="Total"
                            class="w-32 h-11 rounded-lg border px-4 text-sm">


                    </div>
                </div>

                {{-- tombol MORE --}}
                <button type="button" id="add-more"
                    class="text-blue-500 text-sm mt-2">
                    + More
                </button>
            </div>

            {{-- Keterangan --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                <input type="text"
                    name="ket"
                    id="ket"
                    class="w-full h-11 rounded-lg border px-4 text-sm focus:outline-none
                    @error('ket') border-red-500 @else border-gray-300 @enderror"
                >
                @error('ket')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Buttons --}}
            <div class="flex justify-end gap-3 mt-6">
                <button type="button"
                    class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300">
                    Cancel
                </button>

                <button type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                    + Add
                </button>
            </div>

        </form>
    </div>
</div>

<script>
document.getElementById('add-more').addEventListener('click', function () {
    let wrapper = document.getElementById('items-wrapper');

    let newRow = document.createElement('div');
    newRow.classList.add('item-row', 'flex', 'gap-2', 'mb-2');

    newRow.innerHTML = `
        <select name="item_id[]" class="w-full h-11 rounded-lg border px-4 text-sm">
            <option value="">Select Items</option>
            @foreach ($item as $data)
                <option value="{{ $data->id }}">{{ $data->name }}</option>
            @endforeach
        </select>

        <input type="number" name="total[]"
            placeholder="Total"
            class="w-32 h-11 rounded-lg border px-4 text-sm">

        <button type="button" class="remove-btn bg-red-500 text-white px-3 rounded-lg">
            X
        </button>
    `;

    wrapper.appendChild(newRow);
});

// REMOVE BUTTON
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-btn')) {
        e.target.parentElement.remove();
    }
});
</script>
@endsection
