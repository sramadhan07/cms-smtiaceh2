<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Categories extends BaseController
{
    public function index()
    {
        $rows = db_connect()->query('SELECT c.*, COUNT(p.id) AS total FROM categories c LEFT JOIN posts p ON p.category_id = c.id AND p.status != "trash" GROUP BY c.id ORDER BY c.name')->getResultArray();

        return view('admin/categories/index', ['title' => 'Kategori', 'rows' => $rows]);
    }

    public function store()
    {
        helper('url');
        $name = trim((string) $this->request->getPost('name'));
        if ($name === '' || mb_strlen($name) > 100) {
            return redirect()->back()->with('error', 'Nama kategori wajib diisi (maks. 100 karakter).');
        }

        $db   = db_connect();
        $base = url_title($name, '-', true) ?: 'kategori';
        $slug = $base;
        for ($i = 2; $db->table('categories')->where('slug', $slug)->countAllResults() > 0; $i++) {
            $slug = $base . '-' . $i;
        }
        $db->table('categories')->insert(['name' => $name, 'slug' => $slug]);

        return redirect()->back()->with('success', 'Kategori ditambahkan.');
    }

    public function delete(int $id)
    {
        $db = db_connect();
        $db->table('posts')->where('category_id', $id)->update(['category_id' => null]);
        $db->table('categories')->where('id', $id)->delete();

        return redirect()->back()->with('success', 'Kategori dihapus.');
    }
}
