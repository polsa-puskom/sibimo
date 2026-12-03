<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prodi;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth as Login;
use App\Imports\MahasiswaImport;
use Maatwebsite\Excel\Facades\Excel;

class DataMahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $auth = Login::user();
        $admin = $auth->admin;

        $query = Mahasiswa::with('auth', 'prodi');

        // 🔍 Search by NIM or Name
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($subQuery) use ($q) {
                $subQuery->where('nim', 'like', "%$q%")
                    ->orWhere('nama_mahasiswa', 'like', "%$q%");
            });
        }

        // 🎓 Filter by Prodi
        if ($request->filled('prodi')) {
            $query->where('id_prodi', $request->prodi);
        }

        // 📆 Filter by Tahun Masuk
        if ($request->filled('tahun_masuk')) {
            $query->where('tahun_masuk', $request->tahun_masuk);
        }

        // 🔃 Sort by NIM order ASC/DESC
        $order = in_array($request->order, ['asc', 'desc']) ? $request->order : 'asc';
        $query->orderBy('nim', $order);

        // Paginate (10 per page)
        $data = $query->paginate(25);
        $listProdi = Prodi::all();

        return view('content.admin.data-mahasiswa.index', compact('data', 'listProdi'), [
            'roleAdmin' => 'Admin',
            'name' => $admin->name,
            'adminLogin' => $admin,
        ]);
    }

    public function create()
    {
        $prodi = Prodi::all();
        return view('content.admin.data-mahasiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|numeric|digits:8|unique:mahasiswa,nim',
            'nama_mahasiswa' => 'required|string|max:255',
            'id_prodi' => 'required|exists:prodi,id_prodi',
            'tahun_masuk' => 'required|digits:4|integer|min:2000|max:' . date('Y'),
            'no_telepon' => 'required',
            // 'password' => 'required|confirmed',
        ], [
            'nim.unique' => 'Data nim yang Anda tambahkan sudah ada.',


        ]);

        DB::transaction(function () use ($request) {
            $mahasiswa = Mahasiswa::create([
                'nim' => $request->nim,
                'nama_mahasiswa' => $request->nama_mahasiswa,
                'id_prodi' => $request->id_prodi,
                'tahun_masuk' => $request->tahun_masuk,
                'no_telepon' => $request->no_telepon,
            ]);

            Auth::create([
                'id_mahasiswa' => $mahasiswa->id_mahasiswa,
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
            ]);
        });

        return redirect()->route('admin.data-mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $prodi = Prodi::all();
        $mahasiswa = Mahasiswa::with('auth', 'prodi')->findOrFail($id);
        return view('content.admin.data-mahasiswa.edit', compact('mahasiswa', 'prodi'));
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $request->validate([
            'nim' => 'required|numeric|digits:8|unique:mahasiswa,nim,' . $id . ',id_mahasiswa',
            'nama_mahasiswa' => 'required|string|max:255',
            'id_prodi' => 'required|exists:prodi,id_prodi',
            'tahun_masuk' => 'required|digits:4|integer|min:2000|max:' . date('Y'),
            'no_telepon' => 'required',
            'password' => 'nullable|confirmed',
        ]);

        DB::transaction(function () use ($request, $mahasiswa) {
            $mahasiswa->update([
                'nim' => $request->nim,
                'nama_mahasiswa' => $request->nama_mahasiswa,
                'id_prodi' => $request->id_prodi,
                'tahun_masuk' => $request->tahun_masuk,
                'no_telepon' => $request->no_telepon,
            ]);

            $auth = Auth::where('id_mahasiswa', $mahasiswa->id_mahasiswa)->first();
            if ($auth) {
                $auth->update([
                    'password' => $request->password ? Hash::make($request->password) : $auth->password,
                    'role' => 'mahasiswa',
                ]);
            }
        });

        return redirect()->route('admin.data-mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function resetpassword($id)
    {
        $auth = Auth::where('id_mahasiswa', $id)->first();

        if ($auth) {
            $auth->password = Hash::make('mahasiswa123');
            $auth->save();

            return redirect()->back()->with('success', 'Password berhasil di-reset.');
        }

        return redirect()->back()->with('error', 'Akun tidak ditemukan.');
    }


    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            Auth::where('id_mahasiswa', $id)->delete();
            Mahasiswa::findOrFail($id)->delete();
        });

        return redirect()->route('admin.data-mahasiswa.index')->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        try {
            Excel::import(new MahasiswaImport, $request->file('file'));

            // Jika sukses dan tidak ada duplikat yang ditemukan
            return redirect()->back()->with('success', 'Data mahasiswa berhasil diimpor.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            return redirect()->back()->with('error', 'Terdapat kesalahan validasi saat mengimpor.');
        } catch (\Exception $e) {
            // Tangkap error jika duplikat ditemukan dari MahasiswaImport
            return redirect()->back()->with('error', 'Data yang anda impor sudah ada');
        }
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
            Auth::whereIn('id_mahasiswa', $ids)->delete();

            // Ambil setiap instance Mahasiswa lalu hapus satu per satu agar observer berjalan
            $mahasiswaList = Mahasiswa::whereIn('id_mahasiswa', $ids)->get();
            foreach ($mahasiswaList as $mahasiswa) {
                $mahasiswa->delete(); // ✅ Observer akan jalan
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('Bulk delete error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data. Pastikan data tidak terkait dengan tabel lain.',
            ], 500);
        }
    }


}