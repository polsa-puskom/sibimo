<?php

namespace App\Http\Controllers;
use App\Models\Admin;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Pegawai;
use App\Models\DosenRole;
use App\Http\Requests\UserAuthVerifyRequest;
use App\Models\Auth as AuthModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function index(): View
    {
        return view('auth.login');
    }

    public function verify(UserAuthVerifyRequest $request): RedirectResponse
    {
        $credentials = $request->validated();
        $password = $credentials['password'];
        $role = $credentials['role'];
        $identifier = $credentials['identifier']; // bisa berupa email atau nim
        $authUser = null;
        $user = null;
        $availableRoles = [];

        switch ($role) {
            case 'admin':
                // Login Admin
                $user = Admin::where('email', $identifier)->first();
                if (!$user) {
                    return redirect()->route('login')->with('msg', 'Periksa lagi email, password dan role Anda.');
                }
                $authUser = AuthModel::where('id_admin', $user->id_admin)
                    ->where('role', 'admin')
                    ->first();
                break;

            case 'mahasiswa':
                // Login Mahasiswa
                $user = Mahasiswa::where('nim', $identifier)->first();
                if (!$user) {
                    return redirect()->route('login')->with('msg', 'Periksa lagi NIM, password dan role Anda.');
                }
                $authUser = AuthModel::where('id_mahasiswa', $user->id_mahasiswa)
                    ->where('role', 'mahasiswa')
                    ->first();
                break;

            case 'akademik':
            case 'perpustakaan':
                // Login Pegawai Akademik/Perpustakaan
                $user = Pegawai::where('email', $identifier)->first();
                if (!$user) {
                    return redirect()->route('login')->with('msg', 'Periksa lagi email, password dan role Anda.');
                }
                $authUser = AuthModel::where('id_pegawai', $user->id_pegawai)
                    ->where('role', $role)
                    ->first();
                break;

            case 'dospem':
                // Login Dosen (satu pintu)
                $user = Dosen::where('email', $identifier)->first();
                if (!$user) {
                    return redirect()->route('login')->with('msg', 'Periksa lagi email, password dan role Anda.');
                }

                $authUser = AuthModel::where('id_dosen', $user->id_dosen)->first();
                if (!$authUser) {
                    return redirect()->route('login')->with('msg', 'Akun tidak ditemukan.');
                }

                // Ambil semua role dari tabel dosen_role
                $availableRoles = DosenRole::where('id_dosen', $user->id_dosen)
                    ->pluck('role')
                    ->toArray();

                if ($availableRoles === []) {
                    return redirect()->route('login')->with('msg', 'Anda belum memiliki role yang dapat diakses.');
                }
                break;

            default:
                return redirect()->route('login')->with('msg', 'Periksa lagi email, password dan role Anda.');
        }

        // Verifikasi password
        if ($authUser && Hash::check($password, $authUser->password)) {
            Auth::login($authUser);
            $request->session()->regenerate();

            if ($role === 'dospem') {
                $activeRole = in_array('dospem', $availableRoles, true)
                    ? 'dospem'
                    : $availableRoles[0];

                session([
                    'available_roles' => $availableRoles,
                    'active_role' => $activeRole,
                ]);

                return redirect()->intended("/{$activeRole}/home");
            }

            $request->session()->forget('available_roles');
            session(['active_role' => $role]);

            return match ($role) {
                'admin' => redirect()->intended('/admin/home'),
                'mahasiswa' => redirect()->intended('/mahasiswa/home'),
                'akademik' => redirect()->intended('/akademik/home'),
                'perpustakaan' => redirect()->intended('/perpustakaan/home'),
                default => redirect()->route('login')->with('msg', 'Role tidak dikenali.'),
            };
        }

        // Jika password salah atau user tidak ditemukan
        return redirect()->route('login')->with('msg', 'Periksa lagi email, password dan role Anda.');
    }

    public function switchRole(Request $request)
    {
        $role = $request->input('role');

        // Ambil role dari session, bukan dari relasi model
        $availableRoles = session('available_roles', []);

        if (!in_array($role, $availableRoles, true)) {
            abort(403, 'Anda tidak memiliki role ini');
        }

        session(['active_role' => $role]);

        // Redirect ke dashboard sesuai role
        return redirect()->route($role . '.dashboard.index');
    }


    public function logout(): RedirectResponse
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('login');
    }
}
