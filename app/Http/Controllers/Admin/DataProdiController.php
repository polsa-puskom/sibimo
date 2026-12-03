<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Prodi;

class DataProdiController extends Controller
{
    public function index(Request $request)
    {
        $auth = Auth::user();
        $admin = $auth->admin;
        // Gunakan query builder, bukan langsung all()
        $query = Prodi::query();

        // 🔍 Search by Kode atau Nama Prodi
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($subQuery) use ($q) {
                $subQuery->where('kd_prodi', 'like', "%$q%")
                    ->orWhere('nama_prodi', 'like', "%$q%");
            });
        }

        // Ambil data yang sudah difilter
        $prodi = $query->get();
        return view('content.admin.data-prodi.index', [
            'roleAdmin' => 'Admin',
            'name' => $admin->name,
            'adminLogin' => $admin,
            'prodi' => $prodi
        ]);
    }

    public function create()
    {
        return view('content.admin.data-prodi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_prodi' => 'required|unique:prodi,nama_prodi',
            'kd_prodi' => 'required|unique:prodi,kd_prodi',

        ]);

        $request->merge([
            'nama_prodi' => strtoupper($request->nama_prodi),
            'kd_prodi' => strtoupper($request->kd_prodi),
        ]);

        DB::transaction(function () use ($request) {
            $prodi = Prodi::create([
                'nama_prodi' => $request->nama_prodi,
                'kd_prodi' => $request->kd_prodi,
            ]);
        });

        return redirect()->route('admin.data-prodi.index')->with('success', 'Data Prodi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $prodi = Prodi::findOrFail($id);
        return view('content.admin.data-prodi.edit', compact('prodi'));
    }

    public function update(Request $request, $id)
    {
        $prodi = Prodi::findOrFail($id);

        $request->validate([
            'nama_prodi' => 'required|unique:prodi,nama_prodi,' . $id . ',id_prodi',
            'kd_prodi' => 'required|unique:prodi,kd_prodi,' . $id . ',id_prodi',
        ]);

        $request->merge([
            'nama_prodi' => strtoupper($request->nama_prodi),
            'kd_prodi' => strtoupper($request->kd_prodi),
        ]);

        DB::transaction(function () use ($request, $prodi) {
            $prodi->update([
                'nama_prodi' => $request->nama_prodi,
                'kd_prodi' => $request->kd_prodi,
            ]);
        });

        return redirect()->route('admin.data-prodi.index')->with('success', 'Data prodi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            Prodi::findOrFail($id)->delete();
        });

        return redirect()->route('admin.data-prodi.index')->with('success', 'Data Prodi berhasil dihapus.');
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

            // Debug: Cek ID yang diterima (opsional)
            // \Log::info('IDs received:', $ids);

            // Hapus data mahasiswa
            Prodi::whereIn('id_prodi', $ids)->delete();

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
