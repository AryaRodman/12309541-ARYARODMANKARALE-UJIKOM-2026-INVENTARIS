<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Exports\OperatorsExport;
use Maatwebsite\Excel\Facades\Excel;

class OperatorsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // ambil hanya operator
        $staff = User::where('role', 'staff')->get();

        return view('pages.admin.users.operators.index', compact('staff'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.admin.users.operators.add');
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

        // buat user operator
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'staff',
            'password' => '',
        ]);

        // generate password
        $plainPassword = $prefix . $user->id;

        $user->update([
            'password' => Hash::make($plainPassword),
        ]);

        return redirect()->route('operators.index')>with('success', 'Akun berhasil dibuat. Password: ' . $plainPassword);
    }

    /**
     * Show the form for editing (profile sendiri)
     */
    public function edit()
    {
        $selectedOperator = Auth::user();

        return view('pages.staff.users.edit', compact('selectedOperator'));
    }

    /**
     * Update profile sendiri
     */
    public function update(Request $request)
    {
        $operator = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $operator->id,
            'password' => 'nullable|min:6'
        ]);

        $data = $request->only(['name', 'email']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $operator->update($data);

        return redirect()->route('edit-user')->with('success', 'Berhasil edit');
    }

    /**
     * Delete operator (admin action)
     */
    public function destroy($id)
    {
        $operator = User::findOrFail($id);

        $operator->delete();

        return redirect()->route('operators.index')->with('success', 'Berhasil dihapus');
    }

    public function resetPassword($id)
    {
        $user = User::findOrFail($id);

        // ambil 4 huruf awal email
        $prefix = substr($user->email, 0, 4);

        // password default
        $plainPassword = $prefix . $user->id;

        // update password
        $user->update([
            'password' => Hash::make($plainPassword),
        ]);

        return redirect()
            ->route('operators.index')
            ->with('success', 'Password berhasil direset: ' . $plainPassword);
    }

    /**
     * Export operator
     */
    public function export()
    {
        $data = User::where('role', 'staff')->get();

        return Excel::download(new OperatorsExport($data), 'operators.xlsx');
    }
}
