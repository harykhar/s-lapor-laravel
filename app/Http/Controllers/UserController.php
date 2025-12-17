<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Menampilkan daftar user
    public function index()
    {
        // Ambil semua user KECUALI yang sedang login (biar admin gak hapus diri sendiri)
        $users = User::where('id', '!=', auth()->id())->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    // Menghapus user
    public function destroy(User $user)
    {
        // Hapus user tersebut
        $user->delete();
        return back()->with('success', 'User berhasil dihapus dari sistem.');
    }
}