<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Models\UserModel;

class Login extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/admin');
        }

        return view('auth/login', ['title' => 'Login']);
    }

    public function attempt()
    {
        if (! $this->validate([
            'username' => 'required',
            'password' => 'required',
        ])) {
            return redirect()->back()->withInput()->with('error', 'Username dan password wajib diisi.');
        }

        $logs = new ActivityLogModel();
        $ip   = $this->request->getIPAddress();

        // Pembatasan percobaan login: maksimal 5 gagal / 15 menit per IP
        if ($logs->failedAttempts($ip) >= 5) {
            return redirect()->back()->withInput()
                ->with('error', 'Terlalu banyak percobaan gagal. Coba lagi dalam 15 menit.');
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $users = new UserModel();
        $user  = $users->groupStart()
                    ->where('username', $username)
                    ->orWhere('email', $username)
                ->groupEnd()
                ->first();

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            $logs->record($user['id'] ?? null, 'login_failed', 'auth', 'Login gagal untuk: ' . $username);

            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        if ($user['status'] !== 'active') {
            $logs->record((int) $user['id'], 'login_blocked', 'auth', 'Akun tidak aktif');

            return redirect()->back()->withInput()->with('error', 'Akun Anda tidak aktif. Hubungi administrator.');
        }

        // Ambil role dan permission
        $db = db_connect();

        $roles = $db->table('user_roles ur')
            ->select('r.slug')
            ->join('roles r', 'r.id = ur.role_id')
            ->where('ur.user_id', $user['id'])
            ->get()->getResultArray();

        $permissions = $db->table('user_roles ur')
            ->select('p.slug')->distinct()
            ->join('role_permissions rp', 'rp.role_id = ur.role_id')
            ->join('permissions p', 'p.id = rp.permission_id')
            ->where('ur.user_id', $user['id'])
            ->get()->getResultArray();

        // Regenerasi session untuk mencegah session fixation
        session()->regenerate(true);
        session()->set([
            'isLoggedIn'  => true,
            'userId'      => (int) $user['id'],
            'userName'    => $user['name'],
            'username'    => $user['username'],
            'roles'       => array_column($roles, 'slug'),
            'permissions' => array_column($permissions, 'slug'),
        ]);

        $users->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);
        $logs->record((int) $user['id'], 'login', 'auth', 'Login berhasil');

        return redirect()->to('/admin');
    }

    public function logout()
    {
        $userId = session()->get('userId');

        if ($userId) {
            (new ActivityLogModel())->record((int) $userId, 'logout', 'auth', 'Logout');
        }

        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda telah logout.');
    }
}