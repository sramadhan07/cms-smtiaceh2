<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class Page extends BaseController
{
    public function show(string $slug)
    {
        $db   = db_connect();
        $now  = date('Y-m-d H:i:s');
        $page = $db->table('pages')->where('slug', $slug)->where('status', 'publish')->where('published_at <=', $now)->get()->getRowArray();

        if (! $page) {
            throw PageNotFoundException::forPageNotFound();
        }

        $parent = $page['parent_id'] ? $db->table('pages')->select('title, slug')->where('id', $page['parent_id'])->where('status', 'publish')->get()->getRowArray() : null;
        $kids   = $db->table('pages')->select('title, slug')->where('parent_id', $page['id'])->where('status', 'publish')
            ->where('published_at <=', $now)->orderBy('sort_order')->orderBy('title')->get()->getResultArray();

        return view('frontend/page_show', [
            'title' => $page['title'], 'desc' => mb_strimwidth(trim(preg_replace('/\s+/', ' ', strip_tags((string) $page['content']))), 0, 160, '…') ?: null,
            'page' => $page, 'parent' => $parent, 'children' => $kids,
        ]);
    }
}
