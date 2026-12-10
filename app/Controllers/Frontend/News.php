<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class News extends BaseController
{
    public function index()
    {
        helper('site');

        $db  = db_connect();
        $now = date('Y-m-d H:i:s');
        $cat = trim((string) $this->request->getGet('kategori'));
        $q   = trim((string) $this->request->getGet('q'));
        $hasViewCount = $db->fieldExists('view_count', 'posts');

        $cats = $db->query(
            "SELECT c.name, c.slug, COUNT(p.id) total FROM categories c JOIN posts p ON p.category_id = c.id AND p.status = 'publish' AND p.published_at <= ? GROUP BY c.id ORDER BY c.name",
            [$now]
        )->getResultArray();
        $categorySlugs = array_column($cats, 'slug');
        if ($cat !== '' && ! in_array($cat, $categorySlugs, true)) {
            $cat = '';
        }

        $buildPostsQuery = static function () use ($db, $now, $hasViewCount) {
            $query = $db->table('posts p')
                ->select('p.id, p.title, p.slug, p.excerpt, p.content, p.published_at, p.thumbnail, c.name AS category, c.slug AS category_slug')
                ->join('categories c', 'c.id = p.category_id', 'left')
                ->where('p.status', 'publish')
                ->where('p.published_at <=', $now);

            if ($hasViewCount) {
                $query->select('p.view_count');
            } else {
                $query->select('0 AS view_count', false);
            }

            return $query;
        };

        $featured = $buildPostsQuery()
            ->orderBy('p.published_at', 'DESC')
            ->orderBy('p.id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        $popularQuery = $buildPostsQuery();
        if ($hasViewCount) {
            $popularQuery->orderBy('p.view_count', 'DESC');
        }
        $mostRead = $popularQuery
            ->orderBy('p.published_at', 'DESC')
            ->orderBy('p.id', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        $buildGridQuery = static function () use ($buildPostsQuery, $featured, $cat, $q) {
            $query = $buildPostsQuery();
            if ($featured !== null) {
                $query->where('p.id !=', $featured['id']);
            }
            if ($cat !== '') {
                $query->where('c.slug', $cat);
            }
            if ($q !== '') {
                $query->like('p.title', $q);
            }

            return $query;
        };

        $total = $buildGridQuery()->countAllResults();
        $perPage = 9;
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($pages, max(1, (int) $this->request->getGet('page')));
        $rows = $buildGridQuery()
            ->orderBy('p.published_at', 'DESC')
            ->orderBy('p.id', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResultArray();

        return view('frontend/news_index', [
            'title' => 'Berita & Artikel',
            'rows' => $rows,
            'pages' => $pages,
            'page' => $page,
            'total' => $total,
            'cats' => $cats,
            'cat' => $cat,
            'q' => $q,
            'featured' => $featured,
            'mostRead' => $mostRead,
            'hasViewCount' => $hasViewCount,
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

        if ($db->fieldExists('view_count', 'posts')) {
            $db->table('posts')
                ->set('view_count', 'view_count + 1', false)
                ->where('id', $post['id'])
                ->update();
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
