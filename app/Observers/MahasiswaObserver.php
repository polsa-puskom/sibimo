<?php

namespace App\Observers;

use App\Models\Mahasiswa;
use App\Models\BimbinganPKL;
use App\Models\BerkasMahasiswa;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
class MahasiswaObserver
{
    /**
     * Handle the Mahasiswa "created" event.
     */

    public function deleting(Mahasiswa $mahasiswa)
    {
        $nim = $mahasiswa->nim ?? 'unknown';
        Log::info("Observer berjalan untuk mahasiswa: $nim");

        // 🔹 Hapus folder bimbingan PKL mahasiswa
        $folderBimbingan = "bimbingan/mahasiswa/$nim";
        if (Storage::disk('public')->exists($folderBimbingan)) {
            Storage::disk('public')->deleteDirectory($folderBimbingan);
            Log::info("Folder bimbingan dihapus: $folderBimbingan");
        } else {
            Log::warning("Folder bimbingan tidak ditemukan: $folderBimbingan");
        }

        // 🔹 Hapus folder bimbingan full bab pkl mahasiswa
        $folderFullbabPkl = "fullbabpkl/mahasiswa/$nim";
        if (Storage::disk('public')->exists($folderFullbabPkl)) {
            Storage::disk('public')->deleteDirectory($folderFullbabPkl);
            Log::info("Folder bimbingan dihapus: $folderFullbabPkl");
        } else {
            Log::warning("Folder bimbingan tidak ditemukan: $folderFullbabPkl");
        }

        // 🔹 Hapus file balasan Dospem (Bimbingan PKL)
    foreach ($mahasiswa->bimbinganPkl as $bimbingan) {
        // Hapus file balasan dosen pembimbing
        if ($bimbingan->file_balasan) {
            $idDosen = $bimbingan->id_dosen; // Langsung ambil dari kolom id_dosen di bimbingan_pkl
            $fileName = basename($bimbingan->file_balasan); // Pastikan hanya nama file
            
            $pathDospem = "bimbingan/dospem/{$idDosen}/{$fileName}";
            
            try {
                if (Storage::disk('public')->exists($pathDospem)) {
                    Storage::disk('public')->delete($pathDospem);
                    Log::info("[DOSPEM] File dihapus: $pathDospem");
                } else {
                    Log::warning("[DOSPEM] File tidak ditemukan: $pathDospem");
                }
            } catch (\Exception $e) {
                Log::error("[DOSPEM] Gagal hapus: " . $e->getMessage());
            }
        }

        // 🔹 Hapus file balasan Kaprodi (Full Bab PKL) - MASIH DALAM TABLE YANG SAMA
        if ($bimbingan->balasan_fb) {
            $idDosenKaprodi = $bimbingan->id_kaprodi; // Masih ambil id_dosen dari bimbingan_pkl
            $fileNameKaprodi = basename($bimbingan->balasan_fb);
            
            $pathKaprodi = "fullbabpkl/kaprodi/{$idDosenKaprodi}/{$fileNameKaprodi}";
            
            try {
                if (Storage::disk('public')->exists($pathKaprodi)) {
                    Storage::disk('public')->delete($pathKaprodi);
                    Log::info("[KAPRODI] File dihapus: $pathKaprodi"); // Log khusus Kaprodi
                } else {
                    Log::warning("[KAPRODI] File tidak ditemukan: $pathKaprodi");
                }
            } catch (\Exception $e) {
                Log::error("[KAPRODI] Gagal hapus: " . $e->getMessage());
            }
        }
    }


        // 🔹 Hapus record bimbingan dari database
        $mahasiswa->bimbinganPkl()->delete();

        // 🔹 Hapus file berkas mahasiswa (kk, ijazah, akte_kelahiran)
        if ($mahasiswa->berkas) {
            $berkas = $mahasiswa->berkas;

            foreach (['kk', 'ijasah', 'akte_kelahiran'] as $field) {
                $filename = $berkas->$field;
                $path = "berkas/$field/$filename";

                if ($filename && Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                    Log::info("Berkas $field dihapus: $path");
                } else {
                    Log::warning("Berkas $field tidak ditemukan: $path");
                }
            }

            // Hapus record berkas dari database
            $berkas->delete();
        } else {
            Log::warning("Berkas mahasiswa tidak ditemukan untuk: $nim");
        }
    }
    
    public function created(Mahasiswa $mahasiswa): void
    {
        //
    }

    /**
     * Handle the Mahasiswa "updated" event.
     */
    public function updated(Mahasiswa $mahasiswa): void
    {
        //
    }

    /**
     * Handle the Mahasiswa "deleted" event.
     */
    public function deleted(Mahasiswa $mahasiswa): void
    {
        //
    }

    /**
     * Handle the Mahasiswa "restored" event.
     */
    public function restored(Mahasiswa $mahasiswa): void
    {
        //
    }

    /**
     * Handle the Mahasiswa "force deleted" event.
     */
    public function forceDeleted(Mahasiswa $mahasiswa): void
    {
        //
    }
}
