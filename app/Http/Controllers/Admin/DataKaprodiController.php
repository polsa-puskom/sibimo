<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kaprodi;
use App\Models\Dosen;
use App\Models\Prodi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DataKaprodiController extends Controller
{
    public function index(Request $request)
    {
        $auth = Auth::user();
        $admin = $auth->admin;

        $query = Kaprodi::with(['dosen', 'prodi']);

        if ($request->filled('q')) {
            $search = $request->q;

            $query->whereHas('dosen', function ($q2) use ($search) {
                $q2->where('nama', 'like', "%$search%");
            })->orWhereHas('prodi', function ($q3) use ($search) {
                $q3->where('nama_prodi', 'like', "%$search%");
            });
        }

        $kaprodi = $query->get();
        $dosen = Dosen::whereHas('roles', function ($q) {
            $q->where('role', 'kaprodi');
        })->get();
        $prodi = Prodi::all();

        return view('content.admin.data-kaprodi.index', compact('kaprodi', 'dosen', 'prodi'), [
            'roleAdmin' => 'Admin',
            'name' => $admin->name,
            'adminLogin' => $admin,
        ]);
    }


    public function create()
    {
        $dosen = Dosen::all();
        $prodi = Prodi::all();
        return view('content.admin.data-kaprodi.create', compact('dosen', 'prodi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_dosen' => 'required|unique:kaprodi,id_dosen',
            'id_prodi' => 'required|unique:kaprodi,id_prodi',
        ]);

        Kaprodi::create([
            'id_dosen' => $request->id_dosen,
            'id_prodi' => $request->id_prodi,
        ]);

        return redirect()->route('admin.data-kaprodi.index')->with('success', 'Data Kaprodi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kaprodi = Kaprodi::findOrFail($id);
        $dosen = Dosen::all();
        $prodi = Prodi::all();
        return view('content.admin.data-kaprodi.edit', compact('kaprodi', 'dosen', 'prodi'));
    }

    public function update(Request $request, $id)
    {
        $kaprodi = Kaprodi::findOrFail($id);

        $request->validate([
            'id_dosen' => 'required|unique:kaprodi,id_dosen,' . $id . ',id_kaprodi',
            'id_prodi' => 'required|unique:kaprodi,id_prodi,' . $id . ',id_kaprodi',
        ]);

        $kaprodi->update([
            'id_dosen' => $request->id_dosen,
            'id_prodi' => $request->id_prodi,
        ]);

        return redirect()->route('admin.data-kaprodi.index')->with('success', 'Data Kaprodi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Kaprodi::findOrFail($id)->delete();
        return redirect()->route('admin.data-kaprodi.index')->with('success', 'Data Kaprodi berhasil dihapus.');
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
            Kaprodi::whereIn('id_kaprodi', $ids)->delete();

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
