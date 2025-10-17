<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserResetController extends Controller
{
    // 🔹 Tampilkan halaman reset password
    public function index()
    {
        $users = User::all(); // ambil semua user dari database
        return view('admin.reset-password', compact('users'));
    }

    // 🔹 Proses ubah password user
    public function reset(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = User::find($request->user_id);
        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password user berhasil direset!');
    }
}
