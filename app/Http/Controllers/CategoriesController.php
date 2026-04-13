<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $category = Categories::withCount('items')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%$search%")
                    ->orWhere('divisipj', 'like', "%$search%");
            })
            ->get();

        return view('pages.admin.categories.index', compact('category'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('pages.admin.categories.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255',
            'divisipj' => 'required|string|max:255',
        ]);

        Categories::create($request->all());

        return redirect()->route('categories.index')->with('success', 'Produk berhasil ditambahkan!');

    }

    /**
     * Display the specified resource.
     */
    public function show(Categories $categories)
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
        $selectedCategory = Categories::findOrFail($id);
        return view('pages.admin.categories.edit', compact('kategori', 'selectedCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categories $categories, $id)
    {
        //
        $proses = Categories::find($id)->update($request->all());

        return redirect()->route('categories.index')->with('success2', 'Berhasil edit!');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categories $categories, $id)
    {
        //
        $category = Categories::findOrFail($id);
        $category->delete();
        return redirect()->route('categories.index')->with('success3', 'Berhasil dihapus!');
    }
}
