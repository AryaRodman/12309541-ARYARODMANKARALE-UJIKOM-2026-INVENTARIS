@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-xl shadow p-6 overflow-visible">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Edit Account Forms</h2>
                <p class="text-sm text-gray-500">
                    Please <span class="text-red-500">fill all</span> input form with right value.
                </p>
            </div>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('admins.update', $selectedAdmin->id) }}">
            @csrf
            @method('PUT')

            {{-- Name --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $selectedAdmin->name) }}"
                    class="w-full h-11 rounded-lg border px-4 text-sm focus:outline-none
                    @error('name') border-red-500 @else border-gray-300 @enderror"
                >
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email"
                    name="email"
                    id="email"
                    value="{{ old('email', $selectedAdmin->email) }}"
                    class="w-full h-11 rounded-lg border px-4 text-sm focus:outline-none
                    @error('email') border-red-500 @else border-gray-300 @enderror"
                >
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- New password --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">New Password <i>*optional</i></label>
                <input type="text"
                    name="password"
                    id="password"
                    class="w-full h-11 rounded-lg border px-4 text-sm focus:outline-none"
                >

            </div>

            {{-- Buttons --}}
            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('admins.index') }}"><button type="button"
                    class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300">
                    Cancel
                </button></a>

                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg text-sm">
                Submit
                </button>

            </div>

        </form>
    </div>
</div>


@endsection
