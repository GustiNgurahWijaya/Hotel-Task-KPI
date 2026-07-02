<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
    public function index()
    {
        // Mengambil semua user/karyawan yang terdaftar
        $users = User::latest()->get();
        return view('admin.user.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:superadmin,manager,staff', // Validasi Role
            'department' => 'required|in:HK,FO,FB,ENG,IT,ADMIN,DM', // Tambah DM (Duty Manager) jika perlu
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role, // Simpan Role
            'department' => $request->department,
        ]);

        return redirect()->route('admin.user.index')->with('success', 'Karyawan baru berhasil didaftarkan ke sistem.');
    }
}
