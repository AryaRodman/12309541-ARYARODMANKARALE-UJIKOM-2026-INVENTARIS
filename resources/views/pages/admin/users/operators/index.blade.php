@extends('layouts.app')

@section('content')
<div class="p-6">
    <div class="bg-white rounded-xl shadow p-6">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-4">
              @if (@session('success'))
                <script>
                    alert("{{ session('success') }}")
                </script>
              @endif
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Operator Accounts Table</h2>
                <p class="text-sm text-gray-500">Add, delete, update operator accounts</p>
                <p class="text-sm text-gray-500">p.s password 4 character of email and nomor.</p>

            </div>

             <div>
                <a href="{{ route('export-operators') }}">
                    <button class="bg-green-500  text-white px-4 py-2 rounded-lg text-sm">
                    Export Excel
                </button>
                </a>
               <a href="{{ route('operators.create') }}"><button class="bg-blue-500  text-white px-4 py-2 rounded-lg text-sm">
                    + Add
                </button></a>
           </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">#</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Name</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Email</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-600" colspan="2">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($staff as $index => $item)
                        <tr class="border-t">
                            <td class="px-4 py-3 text-sm">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 text-sm">{{ $item['name'] }}</td>
                            <td class="px-4 py-3 text-sm">{{ $item['email'] }}</td>
                            <td>
                                <form method="POST" action="{{ route('operators.reset-password', $item->id) }}" onsubmit="return confirm('Reset password user ini?')">
                                    @csrf
                                    <button class="bg-sky-500 text-white px-4 py-2 rounded-lg text-sm">
                                        Reset Password
                                    </button>
                                </form>
                            </td>
                             <td class="px-4 py-3">
                                <form method="POST" action="{{ route('operators.destroy', $item->id)}} onsubmit="return confirm('Yakin hapus?')"">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm">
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
