<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserResetController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.reset_user', compact('users'));
    }

    public function reset(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::find($request->user_id);
        $user->password = null; // hapus password lama
        $user->save();

        return back()->with('success', "Password user {$user->name} telah direset. User harus membuat password baru saat login.");
    }
}
