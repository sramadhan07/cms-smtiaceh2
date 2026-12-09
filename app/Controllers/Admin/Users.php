<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Models\UserModel;

class Users extends BaseController
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));

        $builder = $this->users
            ->select('users.*, GROUP_CONCAT(r.name SEPARATOR ", ") AS role_names')
            ->join('user_roles ur', 'ur.user_id = users.id', 'left')
            ->join('roles r', 'r.id = ur.role_id', 'left')
            ->where('users.id NOT IN (SELECT ur2.user_id FROM user_roles ur2 JOIN roles r2 ON r2.id = ur2.role_id WHERE r2.slug = \'super-admin\')', null, false)
            ->groupBy('users.id');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('users.name', $keyword)
                ->orLike('users.username', $keyword)
                ->orLike('users.email', $keyword)
                ->groupEnd();
        }

        return view('admin/users/index', [
            'title'   => 'Pengguna',
            'users'   => $builder->orderBy('users.id', 'DESC')->paginate(10),
            'pager'   => $this->users->pager,
            'keyword' => $keyword,
        ]);
    }

    public function create()
    {
        return view('admin/users/form', [
            'title'    => 'Tambah Pengguna',
            'user'     => null,
            'roles'    => db_connect()->table('roles')->where('slug', 'editor')->get()->getResultArray(),
            'userRole' => [],
        ]);
    }

    public function store()
    {
        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'username' => 'required|alpha_dash|min_length[4]|max_length[50]|is_unique[users.username]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'status'   => 'required|in_list[active,inactive,suspended]',
            'role'     => 'required|is_not_unique[roles.id]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $db = db_connect();
        $db->transStart();

        $this->users->insert([
            'name'          => $this->request->getPost('name'),
            'username'      => $this->request->getPost('username'),
            'email'         => $this->request->getPost('email'),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'status'        => $this->request->getPost('status'),
        ]);
        $userId = $this->users->getInsertID();
        $this->syncRoles((int) $userId, [$this->request->getPost('role')]);

        $db->transComplete();

        (new ActivityLogModel())->record((int) session('userId'), 'user_created', 'users', 'Menambah pengguna: ' . $this->request->getPost('username'));

        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        if ($this->isSuperAdmin($id)) {
            return redirect()->to('/admin/profile')->with('error', 'Akun Super Admin dikelola melalui Profil Saya.');
        }

        $user = $this->users->find($id);
        if (! $user) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $userRole = array_column(
            db_connect()->table('user_roles')->where('user_id', $id)->get()->getResultArray(),
            'role_id'
        );

        return view('admin/users/form', [
            'title'    => 'Edit Pengguna',
            'user'     => $user,
            'roles'    => db_connect()->table('roles')->where('slug', 'editor')->get()->getResultArray(),
            'userRole' => $userRole,
        ]);
    }

    public function update(int $id)
    {
        if ($this->isSuperAdmin($id)) {
            return redirect()->to('/admin/profile')->with('error', 'Akun Super Admin dikelola melalui Profil Saya.');
        }

        $user = $this->users->find($id);
        if (! $user) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'username' => 'required|alpha_dash|min_length[4]|max_length[50]|is_unique[users.username,id,' . $id . ']',
            'email'    => 'required|valid_email|is_unique[users.email,id,' . $id . ']',
            'password' => 'permit_empty|min_length[8]',
            'status'   => 'required|in_list[active,inactive,suspended]',
            'role'     => 'required|is_not_unique[roles.id]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        // Cegah akun sendiri dinonaktifkan
        if ($id === (int) session('userId') && $this->request->getPost('status') !== 'active') {
            return redirect()->back()->withInput()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $data = [
            'name'     => $this->request->getPost('name'),
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'status'   => $this->request->getPost('status'),
        ];
        if ($this->request->getPost('password')) {
            $data['password_hash'] = password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $db = db_connect();
        $db->transStart();
        $this->users->update($id, $data);
        $this->syncRoles($id, [$this->request->getPost('role')]);
        $db->transComplete();

        (new ActivityLogModel())->record((int) session('userId'), 'user_updated', 'users', 'Mengubah pengguna ID ' . $id);

        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        if ($this->isSuperAdmin($id)) {
            return redirect()->to('/admin/profile')->with('error', 'Akun Super Admin dikelola melalui Profil Saya.');
        }

        if ($id === (int) session('userId')) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user = $this->users->find($id);
        if (! $user) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $this->users->delete($id);
        (new ActivityLogModel())->record((int) session('userId'), 'user_deleted', 'users', 'Menghapus pengguna: ' . $user['username']);

        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil dihapus.');
    }

    // Akun Super Admin dikelola lewat Profil Saya, bukan daftar pengguna
    private function isSuperAdmin(int $id): bool
    {
        return db_connect()->table('user_roles ur')->join('roles r', 'r.id = ur.role_id')
            ->where('ur.user_id', $id)->where('r.slug', 'super-admin')->countAllResults() > 0;
    }

    private function syncRoles(int $userId, array $roleIds): void
    {
        $db = db_connect();
        $db->table('user_roles')->where('user_id', $userId)->delete();

        foreach (array_unique(array_map('intval', $roleIds)) as $roleId) {
            $db->table('user_roles')->insert(['user_id' => $userId, 'role_id' => $roleId]);
        }
    }
}