<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Soon extends BaseController
{
    public function show(string $slug)
    {
        $name = ucwords(str_replace('-', ' ', $slug));

        return view('admin/soon', ['title' => $name, 'name' => $name]);
    }
}
