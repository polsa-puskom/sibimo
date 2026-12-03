<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NeoFeederSetting;
use App\Models\Prodi;
use App\Models\TahunAkademik;
use App\Services\NeoFeederException;
use App\Services\NeoFeederSettings;
use App\Services\NeoFeederSyncService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class NeoFeederController extends Controller
{
    public function index(NeoFeederSettings $settings): View
    {
        $admin = Auth::user()->admin;
        $values = $settings->all();
        $url = (string) ($values['url'] ?? '');
        $credentialProdi = [];

        try {
            $credentialProdi = app(NeoFeederSyncService::class)->previewCredentialProdi();
        } catch (NeoFeederException) {
            $credentialProdi = [];
        }

        $credentialCodes = array_values(array_filter(array_map(
            static fn (array $row): string => trim((string) ($row['kode_program_studi'] ?? $row['kode_prodi'] ?? '')),
            $credentialProdi
        )));

        return view('content.admin.neo-feeder.index', [
            'roleAdmin' => 'Admin',
            'name' => $admin->name,
            'adminLogin' => $admin,
            'feederUrl' => $url,
            'configured' => $settings->canConnect(),
            'integrationActive' => (bool) ($values['active'] ?? true),
            'allowInsecureHttp' => (bool) ($values['allow_insecure_http'] ?? false),
            'academicPeriods' => TahunAkademik::orderByDesc('nama_tahun_ajaran')->get(),
            'prodiOptions' => Prodi::query()
                ->whereIn('kd_prodi', $credentialCodes)
                ->orderBy('nama_prodi')
                ->get(['id_prodi', 'nama_prodi', 'kd_prodi']),
        ]);
    }

    public function configuration(NeoFeederSettings $settings): View
    {
        $admin = Auth::user()->admin;
        $values = $settings->all();

        return view('content.admin.neo-feeder.configuration', [
            'roleAdmin' => 'Admin',
            'name' => $admin->name,
            'adminLogin' => $admin,
            'feederUrl' => (string) ($values['url'] ?? ''),
            'timeout' => (int) ($values['timeout'] ?? 60),
            'pageSize' => (int) ($values['page_size'] ?? 500),
            'allowInsecureHttp' => (bool) ($values['allow_insecure_http'] ?? false),
            'active' => (bool) ($values['active'] ?? true),
            'usernameConfigured' => filled($values['username'] ?? null),
            'passwordConfigured' => filled($values['password'] ?? null),
        ]);
    }

    public function updateConfiguration(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'url' => ['required', 'url', 'max:2048'],
            'username' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'max:1024'],
            'timeout' => ['required', 'integer', 'between:1,300'],
            'page_size' => ['required', 'integer', 'between:1,1000'],
            'allow_insecure_http' => ['nullable', 'boolean'],
            'active' => ['nullable', 'boolean'],
        ]);

        $scheme = strtolower((string) parse_url($validated['url'], PHP_URL_SCHEME));
        if (! in_array($scheme, ['http', 'https'], true)) {
            return back()->withErrors(['url' => 'URL API harus menggunakan HTTP atau HTTPS.'])->withInput($request->except('password'));
        }

        $setting = NeoFeederSetting::query()->find(1) ?? new NeoFeederSetting;
        if (! $setting->exists) {
            $setting->id = 1;
        }
        $setting->url = $validated['url'];
        $setting->timeout = $validated['timeout'];
        $setting->page_size = $validated['page_size'];
        $setting->allow_insecure_http = $request->boolean('allow_insecure_http');
        $setting->active = $request->boolean('active');

        if (filled($validated['username'] ?? null)) {
            $setting->username = trim($validated['username']);
        }
        if (filled($validated['password'] ?? null)) {
            $setting->password = $validated['password'];
        }

        $setting->save();

        return redirect()->route('admin.neo-feeder.configuration')
            ->with('success', 'Konfigurasi NEO Feeder berhasil disimpan. Rahasia disimpan terenkripsi dan tidak ditampilkan kembali.');
    }

    public function preview(NeoFeederSyncService $service): RedirectResponse
    {
        try {
            $preview = $service->preview();
        } catch (NeoFeederException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()
            ->with('success', 'GET NEO Feeder berhasil. Periksa preview sebelum sinkronisasi.')
            ->with('neo_feeder_preview', $preview);
    }

    public function previewResource(Request $request, string $resource, NeoFeederSyncService $service): RedirectResponse
    {
        if (! in_array($resource, ['mahasiswa', 'dosen', 'prodi', 'tahun-akademik'], true)) {
            abort(404);
        }

        $entryYear = null;
        if ($resource === 'mahasiswa') {
            $entryYearValue = $request->input('angkatan', $request->input('tahun_masuk'));
            if (filled($entryYearValue)) {
                $entryYear = (int) $entryYearValue;
            }
        }
        $prodiId = null;
        if ($resource === 'mahasiswa' && filled($request->input('id_prodi'))) {
            $prodiId = (int) $request->input('id_prodi');
        }

        try {
            $preview = $service->previewResource($resource, $entryYear, $prodiId);
        } catch (NeoFeederException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()->route('admin.neo-feeder.index')
            ->with('success', 'Data '.str_replace('-', ' ', $resource).' berhasil diambil dari NEO Feeder.')
            ->with('neo_feeder_resource_preview', $preview)
            ->with('neo_feeder_active_resource', $resource);
    }

    public function importSelected(Request $request, string $resource, NeoFeederSyncService $service): RedirectResponse
    {
        if (! in_array($resource, ['mahasiswa', 'dosen', 'prodi', 'tahun-akademik'], true)) {
            abort(404);
        }

        $validated = $request->validate([
            'selected' => ['required', 'array', 'min:1'],
            'selected.*' => ['required', 'string', 'max:255'],
        ]);

        try {
            $result = $service->importSelected($resource, $validated['selected']);
        } catch (NeoFeederException $exception) {
            return back()->with('error', $exception->getMessage());
        } catch (QueryException $exception) {
            Log::error('NEO Feeder selected import database error', [
                'resource' => $resource,
                'exception' => $exception,
            ]);

            return back()->with('error', 'Import gagal karena kesalahan database.');
        }

        return redirect()->route('admin.neo-feeder.index')
            ->with('success', 'Data pilihan berhasil diimpor ke master SIBIMO.')
            ->with('neo_feeder_result', $result)
            ->with('neo_feeder_active_resource', $resource);
    }

    public function sync(NeoFeederSyncService $service): RedirectResponse
    {
        set_time_limit(900);
        try {
            $result = $service->sync();
        } catch (NeoFeederException $exception) {
            return back()->with('error', $exception->getMessage());
        } catch (QueryException $exception) {
            Log::error('NEO Feeder sync database error', ['exception' => $exception]);

            return back()->with('error', 'Sinkronisasi gagal karena konflik atau kesalahan database. Tidak ada perubahan yang diterapkan.');
        }

        return back()->with('success', 'Sinkronisasi NEO Feeder selesai.')->with('neo_feeder_result', $result);
    }

    public function syncResource(string $resource, NeoFeederSyncService $service): RedirectResponse
    {
        if (! in_array($resource, ['mahasiswa', 'dosen', 'prodi'], true)) {
            abort(404);
        }

        try {
            $result = $service->syncResource($resource);
        } catch (NeoFeederException $exception) {
            return back()->with('error', $exception->getMessage());
        } catch (QueryException $exception) {
            Log::error('NEO Feeder resource sync database error', [
                'resource' => $resource,
                'exception' => $exception,
            ]);

            return back()->with('error', 'Sinkronisasi gagal karena konflik atau kesalahan database. Tidak ada perubahan yang diterapkan.');
        }

        $labels = [
            'mahasiswa' => 'mahasiswa',
            'dosen' => 'dosen',
            'prodi' => 'program studi',
        ];
        $details = [];
        foreach (['created' => 'baru', 'updated' => 'diperbarui', 'accounts_created' => 'akun dibuat', 'skipped' => 'dilewati'] as $key => $label) {
            if (isset($result[$key])) {
                $details[] = $result[$key].' '.$label;
            }
        }
        if (isset($result['without_email']) && $result['without_email'] > 0) {
            $details[] = $result['without_email'].' tanpa email unik';
        }

        return back()->with('success', 'Sinkronisasi '.ucfirst($labels[$resource]).' selesai: '.implode(', ', $details).'.');
    }

    public function activatePeriod(int $id): RedirectResponse
    {
        $period = TahunAkademik::findOrFail($id);

        DB::transaction(function () use ($period): void {
            TahunAkademik::where('aktif', true)->update(['aktif' => false]);
            $period->update(['aktif' => true]);
        });

        return back()->with('success', 'Tahun akademik aktif SIBIMO berhasil diperbarui.');
    }
}
