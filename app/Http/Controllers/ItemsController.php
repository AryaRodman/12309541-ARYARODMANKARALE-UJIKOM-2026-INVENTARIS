<?php

namespace App\Http\Controllers;

use App\Models\Items;
use App\Models\Lendings;
use App\Models\Categories;
use Illuminate\Http\Request;
use App\Exports\ItemsExport;
use Maatwebsite\Excel\Facades\Excel;

class ItemsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $item = Items::with('category')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%$search%")
                    ->orWhere('total', 'like', "%$search%")
                    ->orWhere('repair', 'like', "%$search%")
                    ->orWhere('lending_total', 'like', "%$search%")
                    ->orWhereHas('category', function ($q) use ($search) {
                        $q->where('name', 'like', "%$search%");
                    });
            })
            ->get();

        return view('pages.admin.items.index', compact('item'));
    }
    public function staff(Request $request)
    {
        $query = Items::with('category');

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('total', 'like', '%' . $request->search . '%')
                ->orWhere('available', 'like', '%' . $request->search . '%')
                ->orWhere('lending_total', 'like', '%' . $request->search . '%')
                ->orWhereHas('category', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%');
                });
        }

        $item = $query->get();

        return view('pages.staff.items.index', compact('item'));
    }

    public function lending($id)
    {
        //
        $item = Items::findOrFail($id);
        $lendings = Lendings::where('item_id', $id)->get();


        return view ('pages.admin.items.lending', compact('item', 'lendings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $kategori = Categories::all();
        return view('pages.admin.items.add', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            "name" => "required|string|max:255",
            "kategori_id" => "required|exists:categories,id",
            "total" => "required|integer|max:255",
        ]);

        Items::create([
            'name' => $request->name,
            'kategori_id'=>$request->kategori_id,
            'total'=>$request->total,
            'repair'=>0,
            'available'=>$request->total,
            'lending_total'=>0,
        ]);
        return redirect()->route('items.index')->with('succes', 'Item berhasil ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(Items $items)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $kategori = Categories::all();
        $selectedItem = Items::findOrFail($id);
        return view('pages.admin.items.edit', compact('kategori', 'selectedItem'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
    {
        $item = Items::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'kategori_id' => 'required|exists:categories,id',
            'total' => 'required|integer',
            'repair' => 'nullable|integer|min:0'
        ]);

        // update data biasa
        $item->update([
            'name' => $request->name,
            'kategori_id' => $request->kategori_id,
            'total' => $request->total,
        ]);

        // 🔥 HANDLE BROKEN ITEM
        if ($request->repair) {

            $repairInput = (int) $request->repair;

            // validasi: tidak boleh lebih dari available
            if ($repairInput > $item->available) {
                return back()->withErrors('Jumlah rusak melebihi stok tersedia!');
            }

            // tambah repair
            $item->increment('repair', $repairInput);

            // kurangi available
            $item->decrement('available', $repairInput);
        }

        return redirect()->route('items.index')->with('success2', 'Berhasil edit');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Items $items, $id)
    {
        //
        $item = Items::findOrFail($id);
        $item->delete();
        return redirect()->route('items.index')->with('success3', 'Berhasil dihapus!');
    }

    public function export()
    {
        return Excel::download(new ItemsExport, 'items.xlsx');
    }
}
