<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth as Login;
use Illuminate\Support\Facades\DB;
use App\Imports\PegawaiImport;
use Maatwebsite\Excel\Facades\Excel;

class DataPegawaiController extends Controller
{
    public function index(Request $request)
    {
        $auth = Login::user();
        $admin = $auth->admin;
        $query = Pegawai::with('auth');

        // 🔍 Search by NIM or Name
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($subQuery) use ($q) {
                $subQuery->where('nip', 'like', "%$q%")
                    ->orWhere('nama_pegawai', 'like', "%$q%");
            });
        }

        $data = $query->paginate(25);
        return view('content.admin.data-pegawai.index', [
            'roleAdmin' => 'Admin',
            'name' => $admin->name,
            'adminLogin' => $admin,
            'data' => $data
        ]);
    }

    public function create()
    {
        return view('content.admin.data-pegawai.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|digits:10|unique:pegawai,nip',
            'nama_pegawai' => 'required|string|max:255',
            'email' => 'required|email|unique:pegawai,email',
            'no_telepon' => 'required',
            // 'password' => 'required|confirmed',
            'role' => 'required|in:akademik,perpustakaan',
        ]);

        DB::transaction(function () use ($request) {
            $pegawai = Pegawai::create([
                'nip' => $request->nip,
                'nama_pegawai' => $request->nama_pegawai,
                'email' => $request->email,
                'no_telepon' => $request->no_telepon,
            ]);

            Auth::create([
                'id_pegawai' => $pegawai->id_pegawai,
                'password' => Hash::make('pegawai123'),
                'role' => $request->role,
            ]);
        });

        return redirect()->route('admin.data-pegawai.index')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pegawai = Pegawai::with('auth')->findOrFail($id);
        return view('content.admin.data-pegawai.edit', compact('pegawai'));
    }

    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $request->validate([
            'nip' => 'required|digits:10|unique:pegawai,nip,' . $id . ',id_pegawai',
            'nama_pegawai' => 'required|string|max:255',
            'email' => 'required|email|unique:pegawai,email,' . $id . ',id_pegawai',
            'no_telepon' => 'required',
            'password' => 'nullable|confirmed',
            'role' => 'required|in:akademik,perpustakaan',
        ]);

        DB::transaction(function () use ($request, $pegawai) {
            $pegawai->update([
                'nip' => $request->nip,
                'nama_pegawai' => $request->nama_pegawai,
                'email' => $request->email,
                'no_telepon' => $request->no_telepon,
            ]);

            $auth = Auth::where('id_pegawai', $pegawai->id_pegawai)->first();
            if ($auth) {
                $auth->update([
                    'password' => $request->password ? Hash::make($request->password) : $auth->password,
                    'role' => $request->role,
                ]);
            }
        });

        return redirect()->route('admin.data-pegawai.index')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function resetpassword($id)
    {
        $auth = Auth::where('id_pegawai', $id)->first();

        if ($auth) {
            $auth->password = Hash::make('pegawai123');
            $auth->save();

            return redirect()->back()->with('success', 'Password berhasil di-reset.');
        }

        return redirect()->back()->with('error', 'Akun tidak ditemukan.');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            Auth::where('id_pegawai', $id)->delete();
            Pegawai::findOrFail($id)->delete();
        });

        return redirect()->route('admin.data-pegawai.index')->with('success', 'Data Pegawai berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new PegawaiImport, $request->file('file'));

        return redirect()->back()->with('success', 'Data dosen berhasil diimpor.');
    }

    public function bulkDelete(Request $request)
    {
        try {
            // Validasi input harus array
            $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'integer'
            ]);

            $ids = $request->input('ids');

            // Hapus data dari tabel auth terlebih dahulu
            Auth::whereIn('id_pegawai', $ids)->delete();

            // Hapus data pegawai
            Pegawai::whereIn('id_pegawai', $ids)->delete();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            // Log error untuk debugging
            \Log::error('Bulk delete error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data. Pastikan data tidak terkait dengan tabel lain.',
            ], 500);
        }
    }

}
