<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Model;

class News extends BaseController
{
    public function index()
    {
        helper('site');

        $now = date('Y-m-d H:i:s');
        $cat = trim((string) $this->request->getGet('kategori'));
        $q   = trim((string) $this->request->getGet('q'));

        $m = (new Model())->setTable('posts');
        $m->select('posts.title, posts.slug, posts.excerpt, posts.content, posts.published_at, posts.thumbnail, c.name AS category')
            ->join('categories c', 'c.id = posts.category_id', 'left')
            ->where('posts.status', 'publish')->where('posts.published_at <=', $now);
        if ($cat !== '') {
            $m->where('c.slug', $cat);
        }
        if ($q !== '') {
            $m->like('posts.title', $q);
        }
        $rows = $m->orderBy('posts.published_at', 'DESC')->paginate(9);

        $cats = db_connect()->query(
            "SELECT c.name, c.slug, COUNT(p.id) total FROM categories c JOIN posts p ON p.category_id = c.id AND p.status = 'publish' AND p.published_at <= ? GROUP BY c.id ORDER BY c.name",
            [$now]
        )->getResultArray();

        return view('frontend/news_index', [
            'title' => 'Berita & Artikel', 'rows' => $rows, 'pages' => $m->pager->getPageCount(),
            'cats' => $cats, 'cat' => $cat, 'q' => $q,
        ]);
    }

    public function show(string $slug)
    {
        helper('site');

        $db   = db_connect();
        $now  = date('Y-m-d H:i:s');
        $post = $db->table('posts p')->select('p.*, c.name AS category, u.name AS author')
            ->join('categories c', 'c.id = p.category_id', 'left')->join('users u', 'u.id = p.author_id', 'left')
            ->where('p.slug', $slug)->where('p.status', 'publish')->where('p.published_at <=', $now)->get()->getRowArray();

        if (! $post) {
            throw PageNotFoundException::forPageNotFound();
        }

        $related = $db->table('posts')->select('title, slug, excerpt, content, published_at, thumbnail')
            ->where('status', 'publish')->where('published_at <=', $now)->where('id !=', $post['id'])
            ->orderBy('published_at', 'DESC')->limit(3)->get()->getResultArray();

        return view('frontend/news_show', [
            'title' => $post['title'], 'desc' => mb_strimwidth(trim(preg_replace('/\s+/', ' ', $post['excerpt'] ?: strip_tags((string) $post['content']))), 0, 160, '…'),
            'post' => $post, 'related' => $related, 'mins' => max(1, (int) ceil(str_word_count(strip_tags((string) $post['content'])) / 200)),
        ]);
    }
}
