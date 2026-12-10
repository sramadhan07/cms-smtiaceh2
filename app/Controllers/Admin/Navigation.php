<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Navigation extends BaseController
{
    public function index()
    {
        $items = db_connect()->table('navigation_items')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->getResultArray();

        return view('admin/appearance/navigation', ['title' => 'Menu Navigasi', 'items' => $items]);
    }

    public function create()
    {
        return view('admin/appearance/navigation_form', ['title' => 'Tambah Tautan Menu', 'item' => null]);
    }

    public function edit(int $id)
    {
        $item = db_connect()->table('navigation_items')->where('id', $id)->get()->getRowArray();
        if (! $item) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('admin/appearance/navigation_form', ['title' => 'Ubah Tautan Menu', 'item' => $item]);
    }

    public function store()
    {
        if (! $this->validateItem()) {
            return redirect()->back()->withInput()->with('error', $this->validationMessage());
        }
        if (! $this->publishAllowed()) {
            return redirect()->back()->withInput()->with('error', 'Anda tidak memiliki izin untuk mengaktifkan tautan navigasi.');
        }

        $data = $this->itemData();
        $data['created_at'] = date('Y-m-d H:i:s');
        if (! db_connect()->table('navigation_items')->insert($data)) {
            return redirect()->back()->withInput()->with('error', 'Tautan menu tidak dapat disimpan.');
        }

        (new ActivityLogModel())->record((int) session('userId'), 'navigation_item_created', 'navigation', 'Menambahkan menu: ' . $data['label']);

        return redirect()->to('/admin/navigation')->with('success', 'Tautan menu berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $db = db_connect();
        $item = $db->table('navigation_items')->where('id', $id)->get()->getRowArray();
        if (! $item) {
            throw PageNotFoundException::forPageNotFound();
        }
        if (! $this->validateItem()) {
            return redirect()->back()->withInput()->with('error', $this->validationMessage());
        }
        if (! $this->publishAllowed()) {
            return redirect()->back()->withInput()->with('error', 'Anda tidak memiliki izin untuk mengaktifkan tautan navigasi.');
        }

        $data = $this->itemData();
        $data['updated_at'] = date('Y-m-d H:i:s');
        if (! $db->table('navigation_items')->where('id', $id)->update($data)) {
            return redirect()->back()->withInput()->with('error', 'Perubahan tautan menu tidak dapat disimpan.');
        }

        (new ActivityLogModel())->record((int) session('userId'), 'navigation_item_updated', 'navigation', 'Memperbarui menu: ' . $data['label']);

        return redirect()->to('/admin/navigation')->with('success', 'Perubahan tautan menu berhasil disimpan.');
    }

    public function delete(int $id)
    {
        $db = db_connect();
        $item = $db->table('navigation_items')->where('id', $id)->get()->getRowArray();
        if (! $item) {
            return redirect()->to('/admin/navigation')->with('error', 'Tautan menu tidak ditemukan.');
        }
        if (! $db->table('navigation_items')->where('id', $id)->delete()) {
            return redirect()->back()->with('error', 'Tautan menu tidak dapat dihapus.');
        }

        (new ActivityLogModel())->record((int) session('userId'), 'navigation_item_deleted', 'navigation', 'Menghapus menu: ' . $item['label']);

        return redirect()->to('/admin/navigation')->with('success', 'Tautan menu berhasil dihapus.');
    }

    private function validateItem(): bool
    {
        if (! $this->validate([
            'label' => 'required|max_length[100]',
            'url' => 'required|max_length[500]',
            'sort_order' => 'permit_empty|integer|greater_than_equal_to[0]',
            'status' => 'required|in_list[draft,publish]',
        ])) {
            return false;
        }

        $url = trim((string) $this->request->getPost('url'));
        if (! $this->isSafeUrl($url)) {
            $this->validator->setError('url', 'Gunakan path internal, tautan HTTPS, atau anchor seperti #kontak.');

            return false;
        }

        return true;
    }

    private function isSafeUrl(string $url): bool
    {
        if ($url === '' || preg_match('/[\x00-\x20\'"<>\\\\()]/', $url)) {
            return false;
        }
        if (preg_match('#^/(?!/)[A-Za-z0-9/_?=&%.-]*$#', $url) || preg_match('/^#[A-Za-z0-9_-]+$/', $url)) {
            return true;
        }

        $parts = parse_url($url);

        return is_array($parts)
            && strtolower((string) ($parts['scheme'] ?? '')) === 'https'
            && ! empty($parts['host'])
            && ! isset($parts['user'])
            && ! isset($parts['pass']);
    }

    private function publishAllowed(): bool
    {
        return $this->request->getPost('status') !== 'publish' || can('navigation.publish');
    }

    private function itemData(): array
    {
        return [
            'label' => trim((string) $this->request->getPost('label')),
            'url' => trim((string) $this->request->getPost('url')),
            'target_blank' => $this->request->getPost('target_blank') === '1' ? 1 : 0,
            'sort_order' => max(0, (int) $this->request->getPost('sort_order')),
            'status' => (string) $this->request->getPost('status'),
        ];
    }

    private function validationMessage(): string
    {
        $errors = $this->validator->getErrors();

        return $errors === [] ? 'Periksa kembali data tautan menu.' : (string) reset($errors);
    }
}
