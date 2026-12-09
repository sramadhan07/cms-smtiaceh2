<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;

class Roles extends BaseController
{
    public function index()
    {
        $roles = db_connect()->table('roles r')
            ->select('r.*, COUNT(DISTINCT rp.permission_id) AS total_permission, COUNT(DISTINCT ur.user_id) AS total_user')
            ->join('role_permissions rp', 'rp.role_id = r.id', 'left')
            ->join('user_roles ur', 'ur.role_id = r.id', 'left')
            ->groupBy('r.id')
            ->orderBy('r.id')
            ->get()->getResultArray();

        return view('admin/roles/index', ['title' => 'Role & Hak Akses', 'roles' => $roles]);
    }

    public function edit(int $id)
    {
        $db   = db_connect();
        $role = $db->table('roles')->where('id', $id)->get()->getRowArray();

        if (! $role) {
            return redirect()->to('/admin/roles')->with('error', 'Role tidak ditemukan.');
        }

        $permissions = $db->table('permissions')->orderBy('module')->orderBy('id')->get()->getResultArray();

        $grouped = [];
        foreach ($permissions as $p) {
            $grouped[$p['module']][] = $p;
        }

        $owned = array_column(
            $db->table('role_permissions')->where('role_id', $id)->get()->getResultArray(),
            'permission_id'
        );

        return view('admin/roles/edit', [
            'title'   => 'Hak Akses: ' . $role['name'],
            'role'    => $role,
            'grouped' => $grouped,
            'owned'   => $owned,
        ]);
    }

    public function update(int $id)
    {
        $db   = db_connect();
        $role = $db->table('roles')->where('id', $id)->get()->getRowArray();

        if (! $role) {
            return redirect()->to('/admin/roles')->with('error', 'Role tidak ditemukan.');
        }

        // Super Admin selalu punya semua akses, tidak boleh diubah
        if ($role['slug'] === 'super-admin') {
            return redirect()->to('/admin/roles')->with('error', 'Hak akses Super Admin tidak dapat diubah.');
        }

        $ids = array_unique(array_map('intval', (array) $this->request->getPost('permissions')));

        $db->transStart();
        $db->table('role_permissions')->where('role_id', $id)->delete();

        if ($ids) {
            // Hanya terima ID permission yang benar-benar ada
            $valid = $db->table('permissions')->select('id')->whereIn('id', $ids)->whereNotIn('module', ['users', 'logs', 'backup', 'settings', 'appearance'])->get()->getResultArray();
            foreach ($valid as $v) {
                $db->table('role_permissions')->insert(['role_id' => $id, 'permission_id' => $v['id']]);
            }
        }
        $db->transComplete();

        (new ActivityLogModel())->record((int) session('userId'), 'role_updated', 'users', 'Mengubah hak akses role: ' . $role['name']);

        return redirect()->to('/admin/roles')->with('success', 'Hak akses role "' . $role['name'] . '" disimpan. Pengguna perlu login ulang agar perubahan berlaku.');
    }
}