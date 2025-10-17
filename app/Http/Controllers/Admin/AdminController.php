<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;   // ✅ Tambahkan baris ini
use Illuminate\Support\Facades\Hash; // ✅ Pastikan juga ini ada (buat password)
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    // 🟢 TAMPILKAN FORM LOGIN ADMIN
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // 🟢 PROSES LOGIN ADMIN
    public function login(Request $request)
    {
        $password = $request->input('password');

        // Password admin statis sementara
        if ($password === 'admin123') {
            // Simpan status login di session
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.reset_password');
        } else {
            return back()->withErrors(['password' => 'Password salah!']);
        }
    }

    // 🟢 TAMPILKAN HALAMAN RESET PASSWORD
    public function showResetPage()
    {
        // Pastikan admin sudah login
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $users = DB::table('users')->get();
        return view('admin.reset_password', compact('users'));
    }

    // 🟢 PROSES RESET PASSWORD USER
    public function resetUserPassword(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $userId = $request->input('user_id');
        $newPassword = $request->input('new_password');

        DB::table('users')
            ->where('id', $userId)
            ->update(['password' => Hash::make($newPassword)]);

        return back()->with('success', 'Password user berhasil direset!');
    }

    public function dashboard()
{
    if (!session('admin_logged_in')) {
        return redirect()->route('admin.login');
    }

    return view('admin.dashboard');
}

public function resetPassword($id)
{
    $user = \App\Models\User::find($id);

    if (!$user) {
        return redirect()->back()->with('error', 'User tidak ditemukan.');
    }

    // Kosongkan password agar user wajib set baru nanti
    $user->password = null;
    $user->save();

    return redirect()->back()->with('success', 'Password user telah direset. User akan diminta membuat password baru saat login.');
}

}
