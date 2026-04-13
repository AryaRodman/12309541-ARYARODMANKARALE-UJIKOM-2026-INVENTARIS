<?php

namespace App\Http\Controllers;

use App\Models\Lendings;
use App\Models\Items;
use Illuminate\Http\Request;
use App\Exports\LendingsExport;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class LendingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $lending = Lendings::with('item')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%$search%")
                    ->orWhere('ket', 'like', "%$search%")
                    ->orWhere('date', 'like', "%$search%")
                    ->orWhere('edited_by', 'like', "%$search%")
                    ->orWhereHas('item', function ($q) use ($search) {
                        $q->where('name', 'like', "%$search%");
                    });
            })
            ->latest()
            ->get();

        return view('pages.staff.lendings.index', compact('lending'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $item = Items::all();
        return view ('pages.staff.lendings.add', compact('item'));
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'item_id' => 'required|array',
            'item_id.*' => 'exists:items,id',
            'total' => 'required|array',
            'total.*' => 'integer|min:1',
            'ket' => 'nullable|string'
        ]);

        $grouped = [];

        foreach ($request->item_id as $index => $itemId) {
            $grouped[$itemId] = ($grouped[$itemId] ?? 0) + $request->total[$index];
        }

        foreach ($grouped as $itemId => $total) {
            $item = Items::findOrFail($itemId);

            if ($total > $item->available) {
                return back()->with('error', 'Jumlah melebihi stok untuk item: ' . $item->name);
            }
        }

         foreach ($request->item_id as $index => $itemId) {

            $item = Items::findOrFail($itemId);

            $requestTotal = $request->total[$index];

            if ($requestTotal > $item->available) {
                return back()->with('error', 'Jumlah melebihi stok tersedia untuk item: ' . $item->name);
            }
        }

        foreach ($request->item_id as $index => $itemId) {

            $item = Items::findOrFail($itemId);
            $requestTotal = $request->total[$index];

            // simpan lending
            Lendings::create([
                'item_id' => $itemId,
                'total' => $requestTotal,
                'name' => $request->name,
                'ket' => $request->ket,
                'date' => now(),
                'returned' => null,
                'edited_by' => Auth::user()->name,
            ]);

            //  update item
            $item->increment('lending_total', $requestTotal);
            $item->decrement('available', $requestTotal);
        }



        return redirect()->route('lendings.index')
            ->with('success', 'Berhasil tambah lending');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lendings $lendings)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lendings $lendings)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Lendings $lendings, $id)
    {
        $lending = Lendings::findOrFail($id);

        if (!$lending->returned) {

            $lending->update([
                'returned' => now()
            ]);

            $item = Items::find($lending->item_id);

            // balikin stok
            $item->decrement('lending_total', $lending->total);
            $item->increment('available', $lending->total);
        }

        return back()->with('success', 'Barang sudah dikembalikan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $lending = Lendings::findOrFail($id);

        $item = Items::find($lending->item_id);


        if (!$lending->returned) {
            $item->decrement('lending_total', $lending->total);
            $item->increment('available', $lending->total);
        }

        $lending->delete();

        return redirect()->route('lendings.index')->with('success', 'Berhasil dihapus');
    }

        public function export()
        {
            return Excel::download(new LendingsExport, 'lendings.xlsx');
        }
}
