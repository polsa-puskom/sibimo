<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Auth;
use Illuminate\Support\Facades\Hash;


class DataAdminController extends Controller
{
    public function editdataadmin($id)
    {
        // Ambil data dari model Admin berdasarkan ID
        $admin = Admin::findOrFail($id);

        return view('content.admin.profil.edit', compact('admin'), [
            'roleAdmin' => 'Admin',
            'name' => $admin->name,
            'adminLogin' => $admin,
        ]);
    }

    public function updatedataadmin(Request $request, $id)
    {
        // Validasi input dari form
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:admin,email,' . $id . ',id_admin',
            'alamat' => 'nullable|string|max:200',
            'no_hp' => 'nullable|string|max:20',
            'password' => 'nullable|confirmed|min:6',
        ], [
            'email.unique' => 'Email sudah digunakan, tolong gunakan email lain.',
        ]);

        // Ambil data admin
        $admin = Admin::findOrFail($id);

        // Update data profil admin
        $admin->update([
            'name' => $request->name,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
        ]);

        // Jika password diisi, update di tabel auth
        // Jika password diisi, update di tabel auth
        if ($request->filled('password')) {
            // Cari auth berdasarkan id_admin
            $auth = Auth::where('id_admin', $admin->id_admin)->first();

            if ($auth) {
                $admin->auth->update([
                    'password' => Hash::make($request->password),
                ]);
            }
        }


        return redirect()->route('admin.data-admin.edit', ['id' => $admin->id_admin])
            ->with('success', 'Data berhasil diperbarui.');
    }
}
