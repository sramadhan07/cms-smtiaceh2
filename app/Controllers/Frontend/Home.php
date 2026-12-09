<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;

class Home extends BaseController
{
    public function index()
    {
        $latest = [];

        try {
            $db = db_connect();

            // Keep the public homepage available even before the content migrations
            // have been run on a fresh installation.
            if ($db->tableExists('posts')) {
                $fields = $db->getFieldNames('posts');
                $select = [];
                foreach (['title', 'slug', 'excerpt', 'content', 'published_at'] as $field) {
                    if (in_array($field, $fields, true)) {
                        $select[] = 'p.' . $field;
                    }
                }

                // These aliases keep the view compatible with older schemas and
                // installations that do not yet have media/category support.
                $select[] = 'NULL AS category';
                $select[] = 'NULL AS thumbnail';

                $query = $db->table('posts p')->select(implode(', ', $select));
                if (in_array('status', $fields, true)) {
                    $query->where('p.status', 'publish');
                }
                if (in_array('published_at', $fields, true)) {
                    $query->where('p.published_at <=', date('Y-m-d H:i:s'));
                }

                if (
                    $db->tableExists('categories')
                    && in_array('category_id', $fields, true)
                    && in_array('name', $db->getFieldNames('categories'), true)
                ) {
                    $query->join('categories c', 'c.id = p.category_id', 'left');
                    $select[count($select) - 2] = 'c.name AS category';
                    $query->select('c.name AS category');
                }

                if (in_array('published_at', $fields, true)) {
                    $query->orderBy('p.published_at', 'DESC');
                } elseif (in_array('id', $fields, true)) {
                    $query->orderBy('p.id', 'DESC');
                }

                $latest = $query->limit(3)->get()->getResultArray();
            }
        } catch (\Throwable $e) {
            log_message('error', 'Home latest-post query failed: {0}', [$e->getMessage()]);
            $latest = [];
        }

        return view('frontend/home', [
            'title' => 'SMK SMTI Banda Aceh',
            'home' => true,
            'preloader' => true,
            'latest' => $latest,
        ]);
    }
}
