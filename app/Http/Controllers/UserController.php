<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // 1. Ambil User dengan role 'user' (Mahasiswa)
        $mahasiswa = User::where('role', 'user')->latest()->get();

        // 2. Ambil User dengan role 'teknisi'
        $teknisi = User::where('role', 'teknisi')->latest()->get();

        // Kirim dua variabel ke view
        return view('admin.users.index', compact('mahasiswa', 'teknisi'));
    }

    public function destroy(User $user)
    {
        // Cegah menghapus sesama admin
        if($user->role == 'admin') {
            return back()->with('error', 'Tidak bisa menghapus Admin!');
        }

        $user->delete();
        return back()->with('success', 'User berhasil dihapus dari sistem.');
    }
}