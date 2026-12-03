<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Models\KontrolBimbingan;
use Carbon\Carbon;
use App\Models\AksesBimbinganManual;


class KontrolBimbinganMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next, $jenis)
    {
        $mahasiswa = auth()->user()->mahasiswa;
        $userTahun = $mahasiswa->tahun_masuk ?? null;
        $userProdi = $mahasiswa->id_prodi ?? null;
        $now = Carbon::now();

        $kontrol = KontrolBimbingan::where('jenis_bimbingan', $jenis)
            ->where('tahun_masuk', $userTahun)
            ->where('id_prodi', $userProdi)
            ->first();

        $aksesManual = AksesBimbinganManual::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('jenis_bimbingan', $jenis)
            ->exists();

        if (
            (!$kontrol ||
                !$kontrol->status_akses ||
                $now->lt($kontrol->tanggal_mulai) ||
                $now->gt($kontrol->tanggal_selesai)) &&
            !$aksesManual
        ) {
            return response()->view('errors.502', ['jenis' => $jenis]);
        }

        return $next($request);
    }


}


// $kontrol = KontrolBimbingan::where('jenis_bimbingan', $jenis)->first();

//         if (!$kontrol || $kontrol->status_akses == 0) {
//             // Redirect ke halaman periode ditutup sesuai jenis
//             return redirect()->route("mahasiswa.$jenis.periode-ditutup");
//         }

//         $now = Carbon::now();
//         if ($now->lt($kontrol->tanggal_mulai) || $now->gt($kontrol->tanggal_selesai)) {
//             return redirect()->route("mahasiswa.$jenis.periode-ditutup");
//         }

//         return $next($request);