<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use CodeIgniter\Model;

/**
 * Basis modul konten ala WordPress. Dipakai Berita & Artikel (posts) dan Halaman (pages).
 */
abstract class ContentBase extends BaseController
{
    protected string $table;
    protected string $route;
    protected string $label;

    private const ALLOWED_TAGS = '<p><br><b><strong><i><em><u><s><ul><ol><li><h2><h3><h4><blockquote><a><img><pre><code><span>';

    protected function isPage(): bool
    {
        return $this->table === 'pages';
    }

    protected function cfg(): array
    {
        return ['route' => $this->route, 'label' => $this->label, 'isPage' => $this->isPage()];
    }

    public function index()
    {
        $db = db_connect();
        $t  = $this->table;

        // Sampah dihapus permanen setelah 30 hari
        $db->table($t)->where('status', 'trash')->where('trashed_at <', date('Y-m-d H:i:s', strtotime('-30 days')))->delete();

        $status = (string) ($this->request->getGet('status') ?: 'all');
        $q      = trim((string) $this->request->getGet('q'));

        $m = (new Model())->setTable($t);
        $m->select("$t.*, u.name AS author")->join('users u', "u.id = $t.author_id", 'left');
        if ($this->isPage()) {
            $m->select('pp.title AS parent_title')->join('pages pp', "pp.id = $t.parent_id", 'left');
        } else {
            $m->select('c.name AS category')->join('categories c', "c.id = $t.category_id", 'left');
        }
        $status === 'all' ? $m->where("$t.status !=", 'trash') : $m->where("$t.status", $status);
        if ($q !== '') {
            $m->like("$t.title", $q);
        }

        return view('admin/content/index', [
            'title'  => $this->label,
            'cfg'    => $this->cfg(),
            'rows'   => $m->orderBy("$t.id", 'DESC')->paginate(10),
            'pager'  => $m->pager,
            'counts' => array_column($db->query("SELECT status s, COUNT(*) c FROM $t GROUP BY status")->getResultArray(), 'c', 's'),
            'status' => $status,
            'q'      => $q,
        ]);
    }

    public function create()
    {
        return $this->form(null, 'Tambah ' . $this->label);
    }

    public function edit(int $id)
    {
        $row = db_connect()->table($this->table)->where('id', $id)->get()->getRowArray();
        if (! $row) {
            return redirect()->to('/admin/' . $this->route)->with('error', 'Data tidak ditemukan.');
        }

        return $this->form($row, 'Edit ' . $this->label);
    }

    private function form(?array $row, string $title)
    {
        $db = db_connect();

        return view('admin/content/form', [
            'title'      => $title,
            'cfg'        => $this->cfg(),
            'row'        => $row,
            'categories' => $this->isPage() ? [] : $db->table('categories')->orderBy('name')->get()->getResultArray(),
            'parents'    => $this->isPage() ? $db->table('pages')->where('status !=', 'trash')->where('id !=', $row['id'] ?? 0)->orderBy('title')->get()->getResultArray() : [],
        ]);
    }

    public function store()
    {
        if (! $this->validateContentRequest()) {
            return redirect()->back()->withInput()->with('error', $this->validationErrorMessage('Judul wajib diisi (maks. 200 karakter).'));
        }

        $db   = db_connect();
        $data = $this->collect(null) + ['author_id' => (int) session('userId'), 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
        $thumbnail = $this->storeThumbnailUpload();
        if ($thumbnail !== null) {
            $data['thumbnail'] = $thumbnail;
        }
        $db->table($this->table)->insert($data);
        $id = $db->insertID();

        (new ActivityLogModel())->record((int) session('userId'), 'content_created', $this->route, 'Membuat: ' . $data['title']);

        return redirect()->to("/admin/{$this->route}/$id/edit")->with('success', 'Tersimpan.');
    }

    public function update(int $id)
    {
        if (! $this->validateContentRequest()) {
            return redirect()->back()->withInput()->with('error', $this->validationErrorMessage('Judul wajib diisi (maks. 200 karakter).'));
        }

        $data = $this->collect($id) + ['updated_at' => date('Y-m-d H:i:s'), 'trashed_at' => null];
        $thumbnail = $this->storeThumbnailUpload();
        if ($thumbnail !== null) {
            $data['thumbnail'] = $thumbnail;
        }
        db_connect()->table($this->table)->where('id', $id)->update($data);

        (new ActivityLogModel())->record((int) session('userId'), 'content_updated', $this->route, 'Mengubah: ' . $data['title']);

        return redirect()->to("/admin/{$this->route}/$id/edit")->with('success', 'Perubahan disimpan.');
    }

    public function trash(int $id)
    {
        db_connect()->table($this->table)->where('id', $id)->update(['status' => 'trash', 'trashed_at' => date('Y-m-d H:i:s')]);
        (new ActivityLogModel())->record((int) session('userId'), 'content_trashed', $this->route, "Memindahkan ID $id ke sampah");

        return redirect()->back()->with('success', 'Dipindahkan ke Sampah (dihapus permanen setelah 30 hari).');
    }

    public function restore(int $id)
    {
        db_connect()->table($this->table)->where('id', $id)->update(['status' => 'draft', 'trashed_at' => null]);

        return redirect()->back()->with('success', 'Dipulihkan sebagai Draf.');
    }

    public function destroy(int $id)
    {
        db_connect()->table($this->table)->where('id', $id)->where('status', 'trash')->delete();
        (new ActivityLogModel())->record((int) session('userId'), 'content_deleted', $this->route, "Menghapus permanen ID $id");

        return redirect()->back()->with('success', 'Dihapus permanen.');
    }

    protected function collect(?int $id): array
    {
        $r      = $this->request;
        $status = $r->getPost('status');
        if (! in_array($status, ['draft', 'review', 'publish'], true)) {
            $status = 'draft';
        }
        if ($status === 'publish' && ! can($this->route . '.publish')) {
            $status = 'review';
        }

        $title = trim((string) $r->getPost('title'));
        $pub   = $r->getPost('published_at');
        $pubAt = $pub ? date('Y-m-d H:i:s', strtotime((string) $pub)) : null;
        if ($status === 'publish' && ! $pubAt) {
            $pubAt = date('Y-m-d H:i:s');
        }

        $d = [
            'title'        => $title,
            'slug'         => $this->uniqueSlug((string) ($r->getPost('slug') ?: $title), $id),
            'content'      => strip_tags((string) $r->getPost('content'), self::ALLOWED_TAGS),
            'status'       => $status,
            'published_at' => $pubAt,
        ];

        if ($this->isPage()) {
            $parent        = (int) $r->getPost('parent_id');
            $d['parent_id'] = ($parent > 0 && $parent !== $id) ? $parent : null;
            $d['template']  = in_array($r->getPost('template'), ['default', 'full', 'profil'], true) ? $r->getPost('template') : 'default';
            $d['sort_order'] = (int) $r->getPost('sort_order');
        } else {
            $d['excerpt']     = trim((string) $r->getPost('excerpt'));
            $cat              = (int) $r->getPost('category_id');
            $d['category_id'] = $cat > 0 ? $cat : null;
        }

        return $d;
    }

    private function validateContentRequest(): bool
    {
        $rules = ['title' => 'required|max_length[200]'];
        $file = $this->isPage() ? null : $this->request->getFile('thumbnail');

        if ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['thumbnail'] = [
                'label' => 'Thumbnail',
                'rules' => 'uploaded[thumbnail]|is_image[thumbnail]|mime_in[thumbnail,image/jpeg,image/png,image/webp]|max_size[thumbnail,5120]',
                'errors' => [
                    'uploaded' => 'Pilih file gambar thumbnail.',
                    'is_image' => 'File thumbnail harus berupa gambar yang valid.',
                    'mime_in'  => 'Format thumbnail harus JPG, PNG, atau WebP.',
                    'max_size' => 'Ukuran thumbnail maksimal 5 MB.',
                ],
            ];
        }

        return $this->validate($rules);
    }

    private function validationErrorMessage(string $fallback): string
    {
        $errors = $this->validator->getErrors();

        return $errors === [] ? $fallback : (string) reset($errors);
    }

    private function storeThumbnailUpload(): ?string
    {
        if ($this->isPage()) {
            return null;
        }

        $file = $this->request->getFile('thumbnail');
        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];
        $mime = $file->getMimeType();
        if (! isset($extensions[$mime])) {
            throw new \RuntimeException('Format thumbnail tidak didukung.');
        }

        $uploadPath = rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'uploads';
        if (! is_dir($uploadPath) && ! mkdir($uploadPath, 0755, true) && ! is_dir($uploadPath)) {
            throw new \RuntimeException('Folder upload thumbnail tidak dapat dibuat.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
        $file->move($uploadPath, $filename);

        return $filename;
    }

    protected function uniqueSlug(string $raw, ?int $id): string
    {
        helper('url');
        $base = url_title($raw, '-', true) ?: 'konten';
        $slug = $base;
        $i    = 2;
        while (db_connect()->table($this->table)->where('slug', $slug)->where('id !=', $id ?? 0)->countAllResults() > 0) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
