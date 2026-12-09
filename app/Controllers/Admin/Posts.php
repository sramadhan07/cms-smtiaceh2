<?php

namespace App\Controllers\Admin;

use App\Models\ActivityLogModel;

class Posts extends ContentBase
{
    protected string $table = 'posts';
    protected string $route = 'posts';
    protected string $label = 'Berita & Artikel';

    // Quick Draft dari dashboard
    public function quickDraft()
    {
        $title = trim((string) $this->request->getPost('title'));
        if ($title === '') {
            return redirect()->to('/admin')->with('error', 'Judul Quick Draft wajib diisi.');
        }

        $db = db_connect();
        $db->table('posts')->insert([
            'title'      => mb_substr($title, 0, 200),
            'slug'       => $this->uniqueSlug($title, null),
            'content'    => '<p>' . esc(trim((string) $this->request->getPost('content'))) . '</p>',
            'status'     => 'draft',
            'author_id'  => (int) session('userId'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        (new ActivityLogModel())->record((int) session('userId'), 'content_created', 'posts', 'Quick Draft: ' . $title);

        return redirect()->to('/admin/posts/' . $db->insertID() . '/edit')->with('success', 'Draf tersimpan. Lanjutkan menulis di sini.');
    }
}
