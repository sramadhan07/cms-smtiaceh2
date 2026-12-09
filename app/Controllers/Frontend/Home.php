<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;

class Home extends BaseController
{
    public function index()
    {
        try {
            $latest = db_connect()->table('posts p')
                // The posts schema does not currently have a thumbnail column.
                // Return a null placeholder so the homepage view can safely use its image fallback.
                ->select('p.title, p.slug, p.excerpt, p.content, p.published_at, c.name AS category, NULL AS thumbnail')
                ->join('categories c', 'c.id = p.category_id', 'left')
                ->where('p.status', 'publish')->where('p.published_at <=', date('Y-m-d H:i:s'))
                ->orderBy('p.published_at', 'DESC')->limit(3)->get()->getResultArray();
        } catch (\Throwable $e) {
            $latest = [];
        }

        return view('frontend/home', ['title' => 'SMK SMTI Banda Aceh', 'home' => true, 'preloader' => true, 'latest' => $latest]);
    }
}
