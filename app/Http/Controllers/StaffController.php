<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function viewAdminManage(Request $request)
    {
        $users = User::all();
        return view('karyawan.manage', compact('users'));
    }

    public function viewAdminEdit(Request $request, $id)
    {
        $users = User::findOrFail($id);
        return view('karyawan.edit', compact('users'));
    }

    public function viewAdminCreate(Request $request)
    {
        return view('karyawan.create');
    }

    public function store(Request $request)
    {
        User::create([
            'name'     => $request->user_name,
            'email'    => $request->user_email,
            'contact'  => $request->user_contact,
            'password' => Hash::make($request->user_password ?? 'modern888'),
            'role'     => $request->user_role ?? 'admin',
        ]);

        return back()->with('success', 'User berhasil dibuat. Password default: modern888');
    }

    public function update(Request $request)
    {
        $user = User::findOrFail($request->id);

        $data = [
            'name'    => $request->user_name,
            'email'   => $request->user_email,
            'contact' => $request->user_contact,
            'role'    => $request->user_role ?? $user->role,
        ];

        if ($request->user_password) {
            $data['password'] = Hash::make($request->user_password);
        }

        $user->update($data);

        return back()->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'User deleted successfully');
    }
}
