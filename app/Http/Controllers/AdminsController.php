<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Exports\AdminsExport;
use Maatwebsite\Excel\Facades\Excel;

class AdminsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // ambil hanya admin
        $admin = User::where('role', 'admin')->get();

        return view('pages.admin.users.admins.index', compact('admin'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.admin.users.admins.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
        ]);

        // ambil 4 huruf awal email
        $prefix = substr($request->email, 0, 4);

        // simpan admin (ke users)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'admin',
            'password' => '',
        ]);

        // buat password
        $plainPassword = $prefix . $user->id;

        $user->update([
            'password' => Hash::make($plainPassword),
        ]);

        return redirect()
            ->route('admins.index')
            ->with('success', 'Akun berhasil dibuat. Password: ' . $plainPassword);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $selectedAdmin = User::findOrFail($id);

        return view('pages.admin.users.admins.edit', compact('selectedAdmin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $admin = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6'
        ]);

        $data = $request->only(['name', 'email']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        return redirect()->route('admins.index')->with('success', 'Berhasil edit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $admin = User::findOrFail($id);

        $admin->delete();

        return redirect()->route('admins.index')->with('success', 'Berhasil dihapus');
    }

    /**
     * Export admin
     */
    public function export()
    {
        $data = User::where('role', 'admin')->get();

        return Excel::download(new AdminsExport($data), 'admins.xlsx');
    }
}
