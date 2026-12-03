<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboard;
use App\Http\Controllers\Kaprodi\DashboardController as KaprodiDashboard;
use App\Http\Controllers\Dospem\DashboardController as DospemDashboard;
use App\Http\Controllers\Direktur\DashboardController as DirekturDashboard;
use App\Http\Controllers\Akademik\DashboardController as AkademikDashboard;
use App\Http\Controllers\Perpustakaan\DashboardController as PerpustakaanDashboard;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\KontrolBimbinganMiddleware;
use PHPUnit\Framework\Attributes\Group;
use Illuminate\Http\Request;
// use BaconQrCode\Writer;
// use BaconQrCode\Renderer\Image\SvgImageBackEnd;
// use BaconQrCode\Renderer\ImageRenderer;
// use BaconQrCode\Renderer\RendererStyle\RendererStyle;


// Halaman awal
Route::get('/', [\App\Http\Controllers\LandingPageController::class, 'index'])->name('lanpage');


// -------------------
// Login & Logout
// -------------------
Route::middleware(\App\Http\Middleware\RedirectIfAuthenticated::class)->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'verify'])->name('auth.verify');
});

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// -------------------
// Dashboard Admin
// -------------------
Route::middleware(['auth', RoleMiddleware::class . ':admin'])->prefix('admin')->group(function () {
    Route::get('/home', [AdminDashboard::class, 'index'])->name('admin.dashboard.index');
    Route::get('/neo-feeder', [\App\Http\Controllers\Admin\NeoFeederController::class, 'index'])->name('admin.neo-feeder.index');
    Route::get('/neo-feeder/configuration', [\App\Http\Controllers\Admin\NeoFeederController::class, 'configuration'])->name('admin.neo-feeder.configuration');
    Route::put('/neo-feeder/configuration', [\App\Http\Controllers\Admin\NeoFeederController::class, 'updateConfiguration'])->name('admin.neo-feeder.configuration.update');
    Route::get('/perpus-webhook', [\App\Http\Controllers\Admin\PerpusWebhookController::class, 'index'])->name('admin.perpus-webhook.index');
    Route::post('/neo-feeder/preview', [\App\Http\Controllers\Admin\NeoFeederController::class, 'preview'])->name('admin.neo-feeder.preview');
    Route::post('/neo-feeder/preview/{resource}', [\App\Http\Controllers\Admin\NeoFeederController::class, 'previewResource'])
        ->whereIn('resource', ['mahasiswa', 'dosen', 'prodi', 'tahun-akademik'])
        ->name('admin.neo-feeder.preview-resource');
    Route::post('/neo-feeder/import/{resource}', [\App\Http\Controllers\Admin\NeoFeederController::class, 'importSelected'])
        ->whereIn('resource', ['mahasiswa', 'dosen', 'prodi', 'tahun-akademik'])
        ->name('admin.neo-feeder.import-selected');
    Route::post('/neo-feeder/sync', [\App\Http\Controllers\Admin\NeoFeederController::class, 'sync'])->name('admin.neo-feeder.sync');
    Route::post('/neo-feeder/sync/{resource}', [\App\Http\Controllers\Admin\NeoFeederController::class, 'syncResource'])
        ->whereIn('resource', ['mahasiswa', 'dosen', 'prodi', 'tahun-akademik'])
        ->name('admin.neo-feeder.sync-resource');
    Route::put('/neo-feeder/academic-period/{id}/activate', [\App\Http\Controllers\Admin\NeoFeederController::class, 'activatePeriod'])->name('admin.neo-feeder.period.activate');

    Route::prefix('data-admin')->group(function () {
        Route::get('/{id}/edit', [\App\Http\Controllers\Admin\DataAdminController::class, 'editdataadmin'])->name('admin.data-admin.edit');
        Route::put('/{id}', [\App\Http\Controllers\Admin\DataAdminController::class, 'updatedataadmin'])->name('admin.data-admin.update');
    });

    Route::prefix('data-mahasiswa')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\DataMahasiswaController::class, 'index'])->name('admin.data-mahasiswa.index');
        Route::get('/create', [\App\Http\Controllers\Admin\DataMahasiswaController::class, 'create'])->name('admin.data-mahasiswa.create');
        Route::post('/store', [\App\Http\Controllers\Admin\DataMahasiswaController::class, 'store'])->name('admin.data-mahasiswa.store');
        Route::get('/{id}/edit', [\App\Http\Controllers\Admin\DataMahasiswaController::class, 'edit'])->name('admin.data-mahasiswa.edit');
        Route::put('/{id}', [\App\Http\Controllers\Admin\DataMahasiswaController::class, 'update'])->name('admin.data-mahasiswa.update');
        Route::delete('/{id}', [\App\Http\Controllers\Admin\DataMahasiswaController::class, 'destroy'])->name('admin.data-mahasiswa.destroy');
        Route::post('/import', [\App\Http\Controllers\Admin\DataMahasiswaController::class, 'import'])->name('admin.data-mahasiswa.import');
        Route::post('/bulk_delete', [\App\Http\Controllers\Admin\DataMahasiswaController::class, 'bulkDelete'])->name('admin.data-mahasiswa.bulkDelete');
        Route::put('/reset_password/{id}', [\App\Http\Controllers\Admin\DataMahasiswaController::class, 'resetpassword'])->name('admin.data-mahasiswa.resetPassword');
    });

    Route::prefix('data-dosen')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\DataDosenController::class, 'index'])->name('admin.data-dosen.index');
        Route::get('/create', [\App\Http\Controllers\Admin\DataDosenController::class, 'create'])->name('admin.data-dosen.create');
        Route::post('/store', [\App\Http\Controllers\Admin\DataDosenController::class, 'store'])->name('admin.data-dosen.store');
        Route::get('/{id}/edit', [\App\Http\Controllers\Admin\DataDosenController::class, 'edit'])->name('admin.data-dosen.edit');
        Route::put('/{id}', [\App\Http\Controllers\Admin\DataDosenController::class, 'update'])->name('admin.data-dosen.update');
        Route::delete('/{id}', [\App\Http\Controllers\Admin\DataDosenController::class, 'destroy'])->name('admin.data-dosen.destroy');
        Route::post('/import', [\App\Http\Controllers\Admin\DataDosenController::class, 'import'])->name('admin.data-dosen.import');
        Route::post('/bulk-delete', [\App\Http\Controllers\Admin\DataDosenController::class, 'bulkDelete'])->name('admin.data-dosen.bulkDelete');
        Route::put('/reset_password/{id}', [\App\Http\Controllers\Admin\DataDosenController::class, 'resetpassword'])->name('admin.data-dosen.resetPassword');
    });

    Route::prefix('data-pegawai')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\DataPegawaiController::class, 'index'])->name('admin.data-pegawai.index');
        Route::get('/create', [\App\Http\Controllers\Admin\DataPegawaiController::class, 'create'])->name('admin.data-pegawai.create');
        Route::post('/store', [\App\Http\Controllers\Admin\DataPegawaiController::class, 'store'])->name('admin.data-pegawai.store');
        Route::get('/{id}/edit', [\App\Http\Controllers\Admin\DataPegawaiController::class, 'edit'])->name('admin.data-pegawai.edit');
        Route::put('/{id}', [\App\Http\Controllers\Admin\DataPegawaiController::class, 'update'])->name('admin.data-pegawai.update');
        Route::delete('/{id}', [\App\Http\Controllers\Admin\DataPegawaiController::class, 'destroy'])->name('admin.data-pegawai.destroy');
        Route::post('/import', [\App\Http\Controllers\Admin\DataPegawaiController::class, 'import'])->name('admin.data-pegawai.import');
        Route::post('/bulk-delete', [\App\Http\Controllers\Admin\DataPegawaiController::class, 'bulkDelete'])->name('admin.data-pegawai.bulkDelete');
        Route::put('/reset_password/{id}', [\App\Http\Controllers\Admin\DataPegawaiController::class, 'resetpassword'])->name('admin.data-pegawai.resetPassword');
    });

    Route::prefix('data-prodi')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\DataProdiController::class, 'index'])->name('admin.data-prodi.index');
        Route::get('/create', [\App\Http\Controllers\Admin\DataProdiController::class, 'create'])->name('admin.data-prodi.create');
        Route::post('/store', [\App\Http\Controllers\Admin\DataProdiController::class, 'store'])->name('admin.data-prodi.store');
        Route::get('/{id}/edit', [\App\Http\Controllers\Admin\DataProdiController::class, 'edit'])->name('admin.data-prodi.edit');
        Route::put('/{id}', [\App\Http\Controllers\Admin\DataProdiController::class, 'update'])->name('admin.data-prodi.update');
        Route::delete('/{id}', [\App\Http\Controllers\Admin\DataProdiController::class, 'destroy'])->name('admin.data-prodi.destroy');
        Route::post('/bulk-delete', [\App\Http\Controllers\Admin\DataProdiController::class, 'bulkDelete'])->name('admin.data-prodi.bulkDelete');
    });

    Route::prefix('data-kaprodi')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\DataKaprodiController::class, 'index'])->name('admin.data-kaprodi.index');
        Route::get('/create', [\App\Http\Controllers\Admin\DataKaprodiController::class, 'create'])->name('admin.data-kaprodi.create');
        Route::post('/store', [\App\Http\Controllers\Admin\DataKaprodiController::class, 'store'])->name('admin.data-kaprodi.store');
        Route::get('/{id}/edit', [\App\Http\Controllers\Admin\DataKaprodiController::class, 'edit'])->name('admin.data-kaprodi.edit');
        Route::put('/{id}', [\App\Http\Controllers\Admin\DataKaprodiController::class, 'update'])->name('admin.data-kaprodi.update');
        Route::delete('/{id}', [\App\Http\Controllers\Admin\DataKaprodiController::class, 'destroy'])->name('admin.data-kaprodi.destroy');
        Route::post('/bulk-delete', [\App\Http\Controllers\Admin\DataKaprodiController::class, 'bulkDelete'])->name('admin.data-kaprodi.bulkDelete');
    });
});


// -------------------
// Dashboard Mahasiswa
// -------------------
Route::middleware(['auth', RoleMiddleware::class . ':mahasiswa'])->prefix('mahasiswa')->group(function () {
    Route::get('/home', [MahasiswaDashboard::class, 'index'])->name('mahasiswa.dashboard.index');
    Route::get('/bukti-pembayaran', [\App\Http\Controllers\BuktiPembayaranController::class, 'index'])->name('mahasiswa.bukti-pembayaran.index');
    Route::post('/bukti-pembayaran/{jenis}', [\App\Http\Controllers\BuktiPembayaranController::class, 'upload'])->name('mahasiswa.bukti-pembayaran.upload');
    Route::get('/bukti-pembayaran/{jenis}/lihat', [\App\Http\Controllers\BuktiPembayaranController::class, 'lihatMilikMahasiswa'])->name('mahasiswa.bukti-pembayaran.lihat');
    Route::get('/panduan-pkl', [\App\Http\Controllers\Mahasiswa\PanduanController::class, 'pkl'])->name('mahasiswa.panduan-pkl.index');
    Route::get('/panduan-pkl/file', [\App\Http\Controllers\Mahasiswa\PanduanController::class, 'filePkl'])->name('mahasiswa.panduan-pkl.file');
    Route::get('/panduan-ta', [\App\Http\Controllers\Mahasiswa\PanduanController::class, 'ta'])->name('mahasiswa.panduan-ta.index');
    Route::get('/panduan-ta/file', [\App\Http\Controllers\Mahasiswa\PanduanController::class, 'fileTa'])->name('mahasiswa.panduan-ta.file');

    Route::prefix('data-mahasiswa')->group(function () {
        Route::get('/{id}/edit', [\App\Http\Controllers\Mahasiswa\DataMahasiswaController::class, 'editdatamahasiswa'])->name('mahasiswa.data-mahasiswa.edit');
        Route::put('/{id}', [\App\Http\Controllers\Mahasiswa\DataMahasiswaController::class, 'updatedatamahasiswa'])->name('mahasiswa.data-mahasiswa.update');
    });

    Route::prefix('berkas-mahasiswa')->group(function () {
        Route::get('/', [\App\Http\Controllers\Mahasiswa\BerkasMahasiswaController::class, 'formUpload'])->name('mahasiswa.berkas-mahasiswa.form');
        Route::post('/upload', [\App\Http\Controllers\Mahasiswa\BerkasMahasiswaController::class, 'upload'])->name('mahasiswa.berkas-mahasiswa.upload');
        Route::delete('/hapus/{field}', [\App\Http\Controllers\Mahasiswa\BerkasMahasiswaController::class, 'hapus'])->name('mahasiswa.berkas-mahasiswa.hapus');
    });

    Route::prefix('pengajuan-pkl')->middleware([KontrolBimbinganMiddleware::class . ':pkl'])->group(function () {
        Route::get('/', [\App\Http\Controllers\Mahasiswa\PengajuanPKLController::class, 'index'])->name('mahasiswa.pengajuan-pkl.index');
        Route::get('/create', [\App\Http\Controllers\Mahasiswa\PengajuanPKLController::class, 'create'])->name('mahasiswa.pengajuan-pkl.create');
        Route::post('/store', [\App\Http\Controllers\Mahasiswa\PengajuanPKLController::class, 'store'])->name('mahasiswa.pengajuan-pkl.store');
        // Route::put('/{id}/update-judul', [\App\Http\Controllers\Mahasiswa\PengajuanPKLController::class, 'updateJudul'])->name('mahasiswa.pengajuan-pkl.updateJudul');
    });

    Route::prefix('pengajuan-ta')->middleware([KontrolBimbinganMiddleware::class . ':ta'])->group(function () {
        Route::get('/', [\App\Http\Controllers\Mahasiswa\PengajuanTAController::class, 'index'])->name('mahasiswa.pengajuan-ta.index');
        Route::get('/create', [\App\Http\Controllers\Mahasiswa\PengajuanTAController::class, 'create'])->name('mahasiswa.pengajuan-ta.create');
        Route::post('/store', [\App\Http\Controllers\Mahasiswa\PengajuanTAController::class, 'store'])->name('mahasiswa.pengajuan-ta.store');
    });

    Route::prefix('bimbingan-pkl')->middleware([KontrolBimbinganMiddleware::class . ':pkl'])->group(function () {
        Route::get('/', [\App\Http\Controllers\Mahasiswa\BimbinganPKLController::class, 'index'])->name('mahasiswa.bimbingan-pkl.index');
        Route::get('/dibatasi', [\App\Http\Controllers\Mahasiswa\BimbinganPKLController::class, 'dibatasi'])->name('mahasiswa.bimbingan-pkl.dibatasi');
        Route::post('/kirim', [\App\Http\Controllers\Mahasiswa\BimbinganPKLController::class, 'store'])->name('mahasiswa.bimbingan-pkl.store');
        Route::get('/riwayat', [\App\Http\Controllers\Mahasiswa\BimbinganPKLController::class, 'riwayatpkl'])->name('mahasiswa.bimbingan-pkl.riwayat');
        Route::get('/cetak', [\App\Http\Controllers\Mahasiswa\BimbinganPKLController::class, 'cetakRiwayat'])->name('mahasiswa.bimbingan-pkl.cetak');
    });

    Route::prefix('bimbingan-pkl')->group(function () {
        Route::get('/fullbab', [\App\Http\Controllers\Mahasiswa\BimbinganPKLController::class, 'fullBab'])->name('mahasiswa.bimbingan-pkl.fullbab');
        Route::post('/fullbab', [\App\Http\Controllers\Mahasiswa\BimbinganPKLController::class, 'kirimFullBab'])->name('mahasiswa.fullbab-pkl.store');
    });

    Route::prefix('distribusi-pkl')->group(function () {
        Route::get('/', [\App\Http\Controllers\Mahasiswa\DistribusiPKLController::class, 'index'])->name('mahasiswa.distribusi.index');
        Route::post('/', [\App\Http\Controllers\Mahasiswa\DistribusiPKLController::class, 'kirim'])->name('mahasiswa.distribusi.kirim');
        Route::get('/download', [\App\Http\Controllers\Mahasiswa\DistribusiPKLController::class, 'download'])->name('mahasiswa.distribusi.download');
    });

    Route::prefix('bimbingan-ta')->middleware([KontrolBimbinganMiddleware::class . ':ta'])->group(function () {
        Route::get('/', [\App\Http\Controllers\Mahasiswa\BimbinganTAController::class, 'index'])->name('mahasiswa.bimbingan-ta.index');
        Route::get('/dibatasi', [\App\Http\Controllers\Mahasiswa\BimbinganTAController::class, 'dibatasi'])->name('mahasiswa.bimbingan-ta.dibatasi');
        Route::post('/kirim', [\App\Http\Controllers\Mahasiswa\BimbinganTAController::class, 'store'])->name('mahasiswa.bimbingan-ta.store');
        Route::get('/riwayat', [\App\Http\Controllers\Mahasiswa\BimbinganTAController::class, 'riwayatTA'])->name('mahasiswa.bimbingan-ta.riwayat');
        Route::get('/cetak', [\App\Http\Controllers\Mahasiswa\BimbinganTAController::class, 'cetakRiwayatTA'])->name('mahasiswa.bimbingan-ta.cetak');
        Route::get('/cetak-pendaftaran-sidang', [\App\Http\Controllers\Mahasiswa\BimbinganTAController::class, 'cetakFormSidang'])->name('mahasiswa.bimbingan-ta.form-sidang');

    });

    Route::prefix('syarat-ta')->middleware([KontrolBimbinganMiddleware::class . ':ta'])->group(function () {
        Route::get('/', [\App\Http\Controllers\Mahasiswa\SyaratTAController::class, 'index'])->name('mahasiswa.syarat-ta.index');
        Route::post('/', [\App\Http\Controllers\Mahasiswa\SyaratTAController::class, 'store'])->name('mahasiswa.syarat-ta.store');
    });

    Route::prefix('revisi-ta')->group(function () {
        Route::get('/', [\App\Http\Controllers\Mahasiswa\RevisiTAController::class, 'index'])->name('mahasiswa.revisi-ta.index');
        Route::post('/kirim', [\App\Http\Controllers\Mahasiswa\RevisiTAController::class, 'store'])->name('mahasiswa.revisi-ta.store');
        Route::get('/pendaftaran-wisuda', [\App\Http\Controllers\Mahasiswa\RevisiTAController::class, 'pendaftaranWisuda'])->name('mahasiswa.pendaftaran-wisuda.index');
        Route::post('/pendaftaran-wisuda/berkas/{jenis}', [\App\Http\Controllers\Mahasiswa\RevisiTAController::class, 'uploadBerkasWisuda'])->name('mahasiswa.pendaftaran-wisuda.upload-berkas');
        Route::get('/pendaftaran-wisuda/berkas/{jenis}', [\App\Http\Controllers\Mahasiswa\RevisiTAController::class, 'lihatBerkasWisuda'])->name('mahasiswa.download.berkas-wisuda');
        Route::get('/dokumen-pendaftaran-wisuda-download/biodata-ijazah', [\App\Http\Controllers\Mahasiswa\RevisiTAController::class, 'downloadBiodataIjazah'])->name('mahasiswa.download.biodata');
        Route::get('/dokumen-pendaftaran-wisuda-download/kelengkapan-wisuda', [\App\Http\Controllers\Mahasiswa\RevisiTAController::class, 'downloadKelengkapanWisuda'])->name('mahasiswa.download.wisuda');
        Route::get('/dokumen-pendaftaran-wisuda-download/bebas-administrasi', [\App\Http\Controllers\Mahasiswa\RevisiTAController::class, 'downloadBebasAdministrasi'])->name('mahasiswa.download.bebasadmin');
    });
    // // 📌 VIEW: Jika periode ditutup
    // Route::view('pkl/periode-ditutup', 'content.mahasiswa.periode_ditutup', ['jenis' => 'PKL'])->name('mahasiswa.pkl.periode-ditutup');
    // Route::view('ta/periode-ditutup', 'content.mahasiswa.periode_ditutup', ['jenis' => 'TA'])->name('mahasiswa.ta.periode-ditutup');
});

// -------------------
// Dashboard Kaprodi
// -------------------
Route::middleware(['auth', RoleMiddleware::class . ':kaprodi'])->prefix('kaprodi')->group(function () {
    Route::get('/home', [KaprodiDashboard::class, 'index'])->name('kaprodi.dashboard.index');

    Route::prefix('data-dosen')->group(function () {
        Route::get('/{id}/edit', [\App\Http\Controllers\Kaprodi\DataDosenController::class, 'editdatadosen'])->name('kaprodi.data-dosen.edit');
        Route::put('/{id}', [\App\Http\Controllers\Kaprodi\DataDosenController::class, 'updatedatadosen'])->name('kaprodi.data-dosen.update');
    });

    Route::prefix('pengajuan-pkl')->group(function () {
        Route::get('/', [\App\Http\Controllers\Kaprodi\PengajuanPKLController::class, 'index'])->name('kaprodi.pengajuan-pkl.index');
        Route::put('/{id}/setujui', [\App\Http\Controllers\Kaprodi\PengajuanPKLController::class, 'approve'])->name('kaprodi.pengajuan-pkl.approve');
        Route::put('/{id}/tolak', [\App\Http\Controllers\Kaprodi\PengajuanPKLController::class, 'reject'])->name('kaprodi.pengajuan-pkl.reject');
        Route::put('/{id}/set-dospem', [\App\Http\Controllers\Kaprodi\PengajuanPKLController::class, 'setDospem'])->name('kaprodi.pengajuan-pkl.set-dospem');
        Route::get('/{id}/surat-tugas/preview', [\App\Http\Controllers\Kaprodi\PengajuanPKLController::class, 'previewSuratTugas'])->name('kaprodi.pengajuan-pkl.surat-tugas.preview');
        Route::post('/{id}/surat-tugas/download', [\App\Http\Controllers\Kaprodi\PengajuanPKLController::class, 'downloadSuratTugas'])->name('kaprodi.pengajuan-pkl.surat-tugas.download');
        Route::post('/{id}/kirim-surat-tugas', [\App\Http\Controllers\Kaprodi\PengajuanPKLController::class, 'kirimSuratTugas'])->name('kaprodi.pengajuan-pkl.kirim-surat-tugas');
        Route::put('/{id}/surat-tugas/nomor', [\App\Http\Controllers\Kaprodi\PengajuanPKLController::class, 'setNomorSuratTugas'])->name('kaprodi.pengajuan-pkl.surat-tugas.set-nomor');
    });

    Route::prefix('pengajuan-ta')->group(function () {
        Route::get('/', [\App\Http\Controllers\Kaprodi\PengajuanTAController::class, 'index'])->name('kaprodi.pengajuan-ta.index');
        Route::put('/{id}/setujui', [\App\Http\Controllers\Kaprodi\PengajuanTAController::class, 'approve'])->name('kaprodi.pengajuan-ta.approve');
        Route::put('/{id}/tolak', [\App\Http\Controllers\Kaprodi\PengajuanTAController::class, 'reject'])->name('kaprodi.pengajuan-ta.reject');
        Route::put('/{id}/set-dospem', [\App\Http\Controllers\Kaprodi\PengajuanTAController::class, 'setDospem'])->name('kaprodi.pengajuan-ta.set-dospem');
        Route::get('/{id}/surat-tugas/preview', [\App\Http\Controllers\Kaprodi\PengajuanTAController::class, 'previewSuratTugas'])->name('kaprodi.pengajuan-ta.surat-tugas.preview');
        Route::post('/{id}/surat-tugas/download', [\App\Http\Controllers\Kaprodi\PengajuanTAController::class, 'downloadSuratTugas'])->name('kaprodi.pengajuan-ta.surat-tugas.download');
        Route::post('/{id}/kirim-surat-tugas', [\App\Http\Controllers\Kaprodi\PengajuanTAController::class, 'kirimSuratTugas'])->name('kaprodi.pengajuan-ta.kirim-surat-tugas');
        Route::put('/{id}/surat-tugas/nomor', [\App\Http\Controllers\Kaprodi\PengajuanTAController::class, 'setNomorSuratTugas'])->name('kaprodi.pengajuan-ta.surat-tugas.set-nomor');
    });

    Route::prefix('fullbab-pkl')->group(function () {
        Route::get('/', [\App\Http\Controllers\Kaprodi\BimbinganFBPKLController::class, 'reviewFullBabForm'])->name('kaprodi.fullbab-pkl.index');
        Route::post('/{id}/respon', [\App\Http\Controllers\Kaprodi\BimbinganFBPKLController::class, 'reviewFullBabSubmit'])->name('kaprodi.fullbab-pkl.respon');
    });

    Route::prefix('monitoring')->group(function () {
        Route::get('/', [\App\Http\Controllers\Kaprodi\MonitoringController::class, 'index'])->name('kaprodi.monitoring.index');
    });

    Route::prefix('laporan-pkl')->group(function () {
        Route::get('/', [\App\Http\Controllers\Kaprodi\LaporanPKLController::class, 'index'])->name('kaprodi.laporan-pkl.index');
        Route::get('/{id}/cetak-kartu', [\App\Http\Controllers\Kaprodi\LaporanPKLController::class, 'cetakKartu'])->name('kaprodi.laporan-pkl.cetak-kartu');
    });

    Route::prefix('laporan-ta')->group(function () {
        Route::get('/', [\App\Http\Controllers\Kaprodi\LaporanTAController::class, 'index'])->name('kaprodi.laporan-ta.index');
        Route::get('/{id}/cetak-kartu', [\App\Http\Controllers\Kaprodi\LaporanTAController::class, 'cetakKartu'])->name('kaprodi.laporan-ta.cetak-kartu');
    });

});

// -------------------
// Dashboard Dospem
// -------------------
Route::middleware(['auth', RoleMiddleware::class . ':dospem'])->prefix('dospem')->group(function () {
    Route::get('/home', [DospemDashboard::class, 'index'])->name('dospem.dashboard.index');
    Route::get('/surat-tugas', [\App\Http\Controllers\Dospem\SuratTugasController::class, 'index'])->name('dospem.surat-tugas.index');
    Route::get('/surat-tugas/pkl/{id}/lihat', [\App\Http\Controllers\Dospem\SuratTugasController::class, 'lihatPKL'])->name('dospem.surat-tugas.pkl.lihat');
    Route::get('/surat-tugas/pkl/{id}/download', [\App\Http\Controllers\Dospem\SuratTugasController::class, 'downloadPKL'])->name('dospem.surat-tugas.pkl.download');
    Route::get('/surat-tugas/ta/{id}/lihat', [\App\Http\Controllers\Dospem\SuratTugasController::class, 'lihatTA'])->name('dospem.surat-tugas.ta.lihat');
    Route::get('/surat-tugas/ta/{id}/download', [\App\Http\Controllers\Dospem\SuratTugasController::class, 'downloadTA'])->name('dospem.surat-tugas.ta.download');

    Route::prefix('data-dosen')->group(function () {
        Route::get('/{id}/edit', [\App\Http\Controllers\Dospem\DataDosenController::class, 'editdatadosen'])->name('dospem.data-dosen.edit');
        Route::put('/{id}', [\App\Http\Controllers\Dospem\DataDosenController::class, 'updatedatadosen'])->name('dospem.data-dosen.update');
    });

    Route::prefix('mahasiswa-bimbingan')->group(function () {
        Route::get('/bimbingan', [\App\Http\Controllers\Dospem\MahasiswaBimbinganController::class, 'indexBimbingan'])->name('dospem.mahasiswa-bimbingan.index');
        Route::put('/{id}/selesaikan-bimbingan', [\App\Http\Controllers\Dospem\MahasiswaBimbinganController::class, 'selesaikanBimbingan'])->name('dospem.bimbingan-pkl.selesaikan-bimbingan');

    });
    Route::prefix('mahasiswa-bimbingan-ta')->group(function () {
        Route::get('/bimbingan', [\App\Http\Controllers\Dospem\MahasiswaBimbinganTAController::class, 'indexBimbingan'])->name('dospem.mahasiswa-bimbingan-ta.index');
        Route::put('/{id}/selesaikan-bimbingan', [\App\Http\Controllers\Dospem\MahasiswaBimbinganTAController::class, 'selesaikanBimbingan'])->name('dospem.bimbingan-pkl.selesaikan-bimbingan-ta');

    });

    Route::prefix('bimbingan-pkl')->group(function () {
        Route::get('/', [\App\Http\Controllers\Dospem\BimbinganPKLController::class, 'index'])->name('dospem.bimbingan-pkl.index');
        Route::post('/{id}/respon', [\App\Http\Controllers\Dospem\BimbinganPKLController::class, 'respon'])->name('dospem.bimbingan-pkl.respon');

    });

    Route::prefix('bimbingan-ta')->group(function () {
        Route::get('/', [\App\Http\Controllers\Dospem\BimbinganTAController::class, 'index'])->name('dospem.bimbingan-ta.index');
        Route::post('/{id}/respon', [\App\Http\Controllers\Dospem\BimbinganTAController::class, 'respon'])->name('dospem.bimbingan-ta.respon');
    });

    Route::prefix('ujian-ta')->group(function () {
        Route::get('/jadwal', [\App\Http\Controllers\Dospem\JadwalSidangController::class, 'jadwalSidang'])->name('dospem.ujian-ta.jadwal');
        Route::get('/penilaian-sidang/{id_sidang}', [\App\Http\Controllers\Dospem\PenilaianSidangController::class, 'index'])->name('dospem.ujian-ta.penilaian');
        Route::post('/penilaian-sidang/{id_sidang}', [\App\Http\Controllers\Dospem\PenilaianSidangController::class, 'store'])->name('dospem.ujian-ta.store');
        Route::post('/penilaian-sidang/{id_sidang}/selesaikan', [\App\Http\Controllers\Dospem\PenilaianSidangController::class, 'selesaikanSidang'])->name('dospem.ujian-ta.selesaikan');
        Route::get('/revisi', [\App\Http\Controllers\Dospem\RevisiTAController::class, 'index'])->name('dosen.revisi-ta.index');
        Route::get('/revisi/{id}', [\App\Http\Controllers\Dospem\RevisiTAController::class, 'show'])->name('dosen.revisi-ta.show');
        Route::post('/revisi/review/{id}', [\App\Http\Controllers\Dospem\RevisiTAController::class, 'review'])->name('dosen.revisi-ta.review');

    });
});

// -------------------
// Dashboard Direktur
// -------------------
Route::middleware(['auth', RoleMiddleware::class . ':direktur'])->prefix('direktur')->group(function () {
    Route::get('/home', [DirekturDashboard::class, 'index'])->name('direktur.dashboard.index');

    Route::prefix('data-dosen')->group(function () {
        Route::get('/{id}/edit', [\App\Http\Controllers\Direktur\DataDosenController::class, 'editdatadosen'])->name('direktur.data-dosen.edit');
        Route::put('/{id}', [\App\Http\Controllers\Direktur\DataDosenController::class, 'updatedatadosen'])->name('direktur.data-dosen.update');
    });

    Route::prefix('laporan-data-mahasiswa')->group(function () {
        Route::get('/', [\App\Http\Controllers\Direktur\DataLaporanController::class, 'index'])->name('direktur.laporan-data-mhs.index');
    });
});

// -------------------
// Dashboard Akademik
// -------------------
Route::middleware(['auth', RoleMiddleware::class . ':akademik'])->prefix('akademik')->group(function () {
    Route::get('/home', [AkademikDashboard::class, 'index'])->name('akademik.dashboard.index');
    Route::get('/bukti-pembayaran/{idMahasiswa}/{jenis}', [\App\Http\Controllers\BuktiPembayaranController::class, 'lihatUntukAkademik'])->name('akademik.bukti-pembayaran.lihat');

    Route::prefix('data-pegawai')->group(function () {
        Route::get('/{id}/edit', [\App\Http\Controllers\Akademik\DataPegawaiController::class, 'editdatapegawai'])->name('akademik.data-pegawai.edit');
        Route::put('/{id}', [\App\Http\Controllers\Akademik\DataPegawaiController::class, 'updatedatapegawai'])->name('akademik.data-pegawai.update');
    });
    Route::prefix('berkas-mahasiswa')->group(function () {
        Route::get('/', [\App\Http\Controllers\Akademik\BerkasMahasiswaController::class, 'index'])->name('akademik.berkas-mahasiswa.index');
    });
    Route::prefix('akses-bimbinganpkl')->group(function () {
        Route::get('/', [\App\Http\Controllers\Akademik\PengajuanPKLController::class, 'index'])->name('akademik.akses-bimbingan-pkl.index');
        Route::put('/{id}/buka', [\App\Http\Controllers\Akademik\PengajuanPKLController::class, 'bukaAksesPKL'])->name('akademik.akses-bimbingan-pkl.buka');
        Route::put('/{id}/tutup', [\App\Http\Controllers\Akademik\PengajuanPKLController::class, 'tutupAksesPKL'])->name('akademik.akses-bimbingan-pkl.tutup');
    });
    Route::prefix('akses-bimbinganta')->group(function () {
        Route::get('/', [\App\Http\Controllers\Akademik\PengajuanTAController::class, 'index'])->name('akademik.akses-bimbingan-ta.index');
        Route::put('/{id}/buka', [\App\Http\Controllers\Akademik\PengajuanTAController::class, 'bukaAksesTA'])->name('akademik.akses-bimbingan-ta.buka');
        Route::put('/{id}/tutup', [\App\Http\Controllers\Akademik\PengajuanTAController::class, 'tutupAksesTA'])->name('akademik.akses-bimbingan-ta.tutup');
    });
    Route::prefix('syarat-ta')->group(function () {
        Route::get('/', [\App\Http\Controllers\Akademik\SyaratTAController::class, 'index'])->name('akademik.syarat-ta.index');
    });
    Route::prefix('laporan-pkl')->group(function () {
        Route::get('/', [\App\Http\Controllers\Akademik\LaporanPKLController::class, 'index'])->name('akademik.laporan-pkl.index');
        Route::get('/{id}/cetak-kartu', [\App\Http\Controllers\Akademik\LaporanPKLController::class, 'cetakKartu'])->name('akademik.laporan-pkl.cetak-kartu');
    });
    Route::prefix('laporan-ta')->group(function () {
        Route::get('/', [\App\Http\Controllers\Akademik\LaporanTAController::class, 'index'])->name('akademik.laporan-ta.index');
        Route::get('/{id}/cetak-kartu', [\App\Http\Controllers\Akademik\LaporanTAController::class, 'cetakKartu'])->name('akademik.laporan-ta.cetak-kartu');
    });
    Route::prefix('kontrol-bimbingan')->group(function () {
        Route::get('/', [\App\Http\Controllers\Akademik\KontrolBimbinganController::class, 'index'])->name('akademik.kontrol-bimbingan.index');
        Route::post('/store', [\App\Http\Controllers\Akademik\KontrolBimbinganController::class, 'store'])->name('akademik.kontrol-bimbingan.store');
        // Route::put('/{id}', [\App\Http\Controllers\Akademik\KontrolBimbinganController::class, 'update'])->name('akademik.kontrol-bimbingan.update');
        Route::get('/manual', [\App\Http\Controllers\Akademik\KontrolBimbinganController::class, 'index'])->name('akademik.kontrol-bimbingan.manual.index');
        Route::post('/manual/store', [\App\Http\Controllers\Akademik\KontrolBimbinganController::class, 'storeManual'])->name('akademik.kontrol-bimbingan.manual.store');
        Route::put('/manual/update/{id}', [\App\Http\Controllers\Akademik\KontrolBimbinganController::class, 'updateManual'])->name('akademik.kontrol-bimbingan.manual.update');
        Route::delete('/manual/hapus/{id}', [\App\Http\Controllers\Akademik\KontrolBimbinganController::class, 'destroyManual'])->name('akademik.kontrol-bimbingan.manual.destroy');
    });
    Route::prefix('penjadwalan-sidang')->group(function () {
        Route::get('/', [\App\Http\Controllers\Akademik\PenjadwalanSidangController::class, 'index'])->name('akademik.penjadwalan-sidang.index');
        Route::post('/store', [\App\Http\Controllers\Akademik\PenjadwalanSidangController::class, 'store'])->name('akademik.penjadwalan-sidang.store');
        Route::get('/{id}/show', [\App\Http\Controllers\Akademik\PenjadwalanSidangController::class, 'show'])->name('akademik.penjadwalan-sidang.show');

        Route::post('/storeruang', [\App\Http\Controllers\Akademik\PenjadwalanSidangController::class, 'storeRuang'])->name('akademik.penjadwalan-sidang.storeruang');
        Route::put('/{id}/updateruang', [\App\Http\Controllers\Akademik\PenjadwalanSidangController::class, 'updateRuang'])->name('akademik.penjadwalan-sidang.updateruang');
        Route::delete('/{id}/deleteruang', [\App\Http\Controllers\Akademik\PenjadwalanSidangController::class, 'deleteRuang'])->name('akademik.penjadwalan-sidang.destroyruang');

        Route::post('/storewaktu', [\App\Http\Controllers\Akademik\PenjadwalanSidangController::class, 'storeWaktu'])->name('akademik.penjadwalan-sidang.storewaktu');
        Route::put('/{id}/updatewaktu', [\App\Http\Controllers\Akademik\PenjadwalanSidangController::class, 'updateWaktu'])->name('akademik.penjadwalan-sidang.updatewaktu');
        Route::delete('/{id}/deletewaktu', [\App\Http\Controllers\Akademik\PenjadwalanSidangController::class, 'deleteWaktu'])->name('akademik.penjadwalan-sidang.destroywaktu');
    });
    Route::prefix('rekap-nilai')->group(function () {
        Route::get('/hasil-ujian', [\App\Http\Controllers\Akademik\RekapUjianController::class, 'index'])->name('akademik.hasil-ujian.index');
        Route::get('/download/{id}/berita-acara', [\App\Http\Controllers\Akademik\RekapUjianController::class, 'downloadBeritaAcara'])->name('akademik.hasil-ujian.berita_acara');
        Route::get('/download/{id}/laporan-nilai/ketua', [\App\Http\Controllers\Akademik\RekapUjianController::class, 'downloadLaporanNilaiKetua'])->name('akademik.hasil-ujian.laporan_nilai.ketua');
        Route::get('/download/{id}/laporan-nilai/penguji', [\App\Http\Controllers\Akademik\RekapUjianController::class, 'downloadLaporanNilaiPenguji'])->name('akademik.hasil-ujian.laporan_nilai.penguji');
        Route::get('/download/{id}/laporan-nilai/pembimbing', [\App\Http\Controllers\Akademik\RekapUjianController::class, 'downloadLaporanNilaiPembimbing'])->name('akademik.hasil-ujian.laporan_nilai.pembimbing');
    });
    Route::prefix('skala-nilai-sidang')->group(function () {
        Route::get('/', [\App\Http\Controllers\Akademik\SkalaNilaiSidangController::class, 'index'])->name('akademik.skala-nilai-sidang.index');
        Route::put('/', [\App\Http\Controllers\Akademik\SkalaNilaiSidangController::class, 'update'])->name('akademik.skala-nilai-sidang.update');
    });
    Route::prefix('rekap-ujian-sidang-ta')->group(function () {
        Route::get('/', [\App\Http\Controllers\Akademik\RekapUjianSidangController::class, 'index'])->name('akademik.rekap-ujian-sidang.index');
        Route::get('/export', [\App\Http\Controllers\Akademik\RekapUjianSidangController::class, 'export'])->name('akademik.rekap-ujian-sidang.export');
    });
    Route::prefix('daftar-wisudawan')->group(function () {
        Route::get('/', [\App\Http\Controllers\Akademik\DaftarWisudawanController::class, 'index'])->name('akademik.daftar-wisudawan.index');
        Route::get('/export', [\App\Http\Controllers\Akademik\DaftarWisudawanController::class, 'export'])->name('akademik.daftar-wisudawan.export');
        Route::get('/{idMahasiswa}/berkas/{jenis}', [\App\Http\Controllers\Akademik\DaftarWisudawanController::class, 'lihatBerkas'])->name('akademik.daftar-wisudawan.berkas');
    });

    Route::prefix('panel-informasi')->group(function () {
        Route::get('/', [\App\Http\Controllers\Akademik\PanelInformasiController::class, 'index'])->name('akademik.panelinfo.index');
        Route::post('/upload/{type}', [\App\Http\Controllers\Akademik\PanelInformasiController::class, 'upload'])->name('akademik.panelinfo.store');
    });

    Route::prefix('monitoring')->group(function () {
        Route::get('/', [\App\Http\Controllers\Akademik\MonitoringController::class, 'index'])->name('akademik.monitoring.index');
    });

    Route::prefix('laporan-pkl')->group(function () {
        Route::get('/', [\App\Http\Controllers\Akademik\LaporanPKLController::class, 'index'])->name('akademik.laporan-pkl.index');
    });

    Route::prefix('laporan-ta')->group(function () {
        Route::get('/', [\App\Http\Controllers\Akademik\LaporanTAController::class, 'index'])->name('akademik.laporan-ta.index');
    });
});

// -------------------
// Dashboard Perpustakaan
// -------------------
Route::middleware(['auth', RoleMiddleware::class . ':perpustakaan'])->prefix('perpustakaan')->group(function () {
    Route::get('/home', [PerpustakaanDashboard::class, 'index'])->name('perpustakaan.dashboard.index');

    Route::prefix('data-pegawai')->group(function () {
        Route::get('/{id}/edit', [\App\Http\Controllers\Perpustakaan\DataPegawaiController::class, 'editdatapegawai'])->name('perpustakaan.data-pegawai.edit');
        Route::put('/{id}', [\App\Http\Controllers\Perpustakaan\DataPegawaiController::class, 'updatedatapegawai'])->name('perpustakaan.data-pegawai.update');
    });

    Route::prefix('distribusi-pkl')->group(function () {
        Route::get('/', [\App\Http\Controllers\Perpustakaan\DistribusiPKLController::class, 'index'])->name('perpustakaan.distribusi-pkl.index');
    });

});


Route::get('/switch-role', function (Request $request) {
    $role = $request->query('role'); // Ambil dari query string ?role=

    $availableRoles = session('available_roles', []);
    if (in_array($role, $availableRoles, true)) {
        session(['active_role' => $role]);
        return redirect()->route($role . '.dashboard.index');
    }

    abort(403, 'Role tidak valid');
})->middleware('auth')->name('switch-role');
