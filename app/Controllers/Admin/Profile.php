<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Models\UserModel;

class Profile extends BaseController
{
    public function index()
    {
        $user = (new UserModel())->find(session('userId'));

        return view('admin/profile', ['title' => 'Profil Saya', 'user' => $user]);
    }

    public function update()
    {
        $id    = (int) session('userId');
        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'username' => 'required|alpha_dash|min_length[4]|max_length[50]|is_unique[users.username,id,' . $id . ']',
            'email'    => 'required|valid_email|is_unique[users.email,id,' . $id . ']',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $data = [
            'name'     => trim((string) $this->request->getPost('name')),
            'username' => trim((string) $this->request->getPost('username')),
            'email'    => trim((string) $this->request->getPost('email')),
        ];
        (new UserModel())->update($id, $data);
        session()->set(['userName' => $data['name'], 'username' => $data['username']]);

        (new ActivityLogModel())->record($id, 'profile_updated', 'auth', 'Profil diperbarui');

        return redirect()->to('/admin/profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
