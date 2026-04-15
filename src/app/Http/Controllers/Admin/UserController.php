<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        $roles = Role::all();
        // Ganti 'akun' dengan 'admin.users.akun' jika file di dalam folder
        return view('akun', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role'     => 'required', // super_admin atau user
            'access'   => 'nullable|array', 
        ]);

        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'access'    => $request->access, // Simpan pilihan checkbox
            'is_active' => 1,
        ]);

        // Pasang Role Spatie (super_admin / user)
        $user->assignRole($request->role);

        return redirect()->back()->with('success', 'User ' . $user->name . ' Berhasil Dibuat sebagai ' . $request->role);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Gak bisa hapus diri sendiri, Bang!');
        }
        $user->delete();
        return redirect()->back()->with('success', 'User berhasil dihapus!');
    }
}