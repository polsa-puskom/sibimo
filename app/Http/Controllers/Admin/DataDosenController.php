<?php

namespace App\Http\Controllers\Admin;


use App\Models\DosenRole;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dosen;
use App\Models\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth as Login;
use Illuminate\Support\Facades\DB;
use App\Imports\DosenImport;
use Maatwebsite\Excel\Facades\Excel;

class DataDosenController extends Controller
{
    public function index(Request $request)
    {
        $auth = Login::user();
        $admin = $auth->admin;

        $query = Dosen::with('auth');

        // 🔍 Search by NIM or Name
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($subQuery) use ($q) {
                $subQuery->where('nuptk', 'like', "%$q%")
                    ->orWhere('nama', 'like', "%$q%");
            });
        }

        $data = $query->paginate(25);
        return view('content.admin.data-dosen.index', [
            'roleAdmin' => 'Admin',
            'name' => $admin->name,
            'adminLogin' => $admin,
            'data' => $data
        ]);
    }

    public function create()
    {
        return view('content.admin.data-dosen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nuptk' => 'required|digits:16|unique:dosen,nuptk',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:dosen,email',
            'no_telepon' => 'required|string|max:20',
            // 'password' => 'required|confirmed|min:6',
            'roles' => 'required|array|min:1',
            'roles.*' => 'in:kaprodi,dospem,direktur'
        ]);

        DB::beginTransaction();

        try {
            // Simpan data dosen
            $dosen = DB::table('dosen')->insertGetId([
                'nuptk' => $request->nuptk,
                'nama' => $request->nama,
                'email' => $request->email,
                'no_telepon' => $request->no_telepon,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Simpan password ke tabel auth
            DB::table('auth')->insert([
                'id_dosen' => $dosen, // pastikan ada foreign key dosen_id di tabel auth
                'password' => Hash::make('dosen123'),

            ]);

            // Simpan semua role ke tabel dosen_role
            foreach ($request->roles as $role) {
                DB::table('dosen_role')->insert([
                    'id_dosen' => $dosen,
                    'role' => $role,

                ]);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Data dosen berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        return view('content.admin.data-dosen.edit', compact('dosen'));
    }

    public function update(Request $request, $id)
    {

        $dosen = Dosen::findOrFail($id);
        $request->validate([
            'nuptk' => 'required|digits:16|unique:dosen,nuptk,' . $id . ',id_dosen',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:dosen,email,' . $id . ',id_dosen',
            'no_telepon' => 'required|string|max:20',
            'password' => 'nullable|confirmed|min:6',
            'roles' => 'required|array|min:1',
            'roles.*' => 'in:kaprodi,dospem,direktur'
        ]);

        DB::beginTransaction();

        try {
            // Update tabel dosen
            DB::table('dosen')->where('id_dosen', $id)->update([
                'nuptk' => $request->nuptk,
                'nama' => $request->nama,
                'email' => $request->email,
                'no_telepon' => $request->no_telepon,
            ]);

            // Update password jika diisi
            if ($request->filled('password')) {
                DB::table('auth')->where('id_dosen', $id)->update([
                    'password' => Hash::make($request->password),
                ]);
            }

            // Hapus role lama
            DB::table('dosen_role')->where('id_dosen', $id)->delete();

            // Simpan role baru
            foreach ($request->roles as $role) {
                DB::table('dosen_role')->insert([
                    'id_dosen' => $id,
                    'role' => $role,
                ]);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Data dosen berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            Auth::where('id_dosen', $id)->delete();
            Dosen::findOrFail($id)->delete();
        });

        return redirect()->route('admin.data-dosen.index')->with('success', 'Data dosen berhasil dihapus.');
    }

    public function resetpassword($id)
    {
        $auth = Auth::where('id_dosen', $id)->first();

        if ($auth) {
            $auth->password = Hash::make('dosen123');
            $auth->save();

            return redirect()->back()->with('success', 'Password berhasil di-reset.');
        }

        return redirect()->back()->with('error', 'Akun tidak ditemukan.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new DosenImport, $request->file('file'));

        return redirect()->back()->with('success', 'Data dosen berhasil diimpor.');
    }

    public function bulkDelete(Request $request)
    {
        try {
            // Ambil data sebagai array
            $ids = $request->input('ids');

            // Validasi
            if (!is_array($ids)) {
                throw new \Exception("Data ID tidak valid.");
            }

            // Konversi ke integer
            $ids = array_map('intval', $ids);

            // Hapus data
            DosenRole::whereIn('id_dosen', $ids)->delete();
            Dosen::whereIn('id_dosen', $ids)->delete();
            Auth::whereIn('id_dosen', $ids)->delete();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500); // Tambahkan status code 500 untuk error
        }
    }




}
