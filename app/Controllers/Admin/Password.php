<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Models\UserModel;

class Password extends BaseController
{
    public function index()
    {
        return view('admin/password', ['title' => 'Ganti Password']);
    }

    public function update()
    {
        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[8]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $users = new UserModel();
        $user  = $users->find(session('userId'));

        if (! $user || ! password_verify((string) $this->request->getPost('current_password'), $user['password_hash'])) {
            return redirect()->back()->with('error', 'Password saat ini salah.');
        }

        $users->update($user['id'], [
            'password_hash' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT),
        ]);

        (new ActivityLogModel())->record((int) $user['id'], 'password_changed', 'auth', 'Password diganti');

        return redirect()->back()->with('success', 'Password berhasil diganti.');
    }
}