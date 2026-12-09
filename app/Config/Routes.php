<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Frontend\Home::index');

// Autentikasi
$routes->get('login', 'Auth\Login::index');
$routes->post('login', 'Auth\Login::attempt');
$routes->post('logout', 'Auth\Login::logout');

// Area admin (wajib login)
$routes->group('admin', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');

    // Profil saya
    $routes->get('profile', 'Admin\Profile::index');
    $routes->post('profile', 'Admin\Profile::update');

    // Konten (Berita & Artikel, Halaman)
    $routes->post('posts/quick-draft', 'Admin\Posts::quickDraft', ['filter' => 'permission:posts.create']);
    foreach (['posts' => 'Posts', 'pages' => 'Pages'] as $r => $c) {
        $routes->get($r, "Admin\\$c::index", ['filter' => "permission:$r.view"]);
        $routes->get("$r/create", "Admin\\$c::create", ['filter' => "permission:$r.create"]);
        $routes->post("$r/store", "Admin\\$c::store", ['filter' => "permission:$r.create"]);
        $routes->get("$r/(:num)/edit", "Admin\\$c::edit/$1", ['filter' => "permission:$r.edit"]);
        $routes->post("$r/(:num)/update", "Admin\\$c::update/$1", ['filter' => "permission:$r.edit"]);
        $routes->post("$r/(:num)/trash", "Admin\\$c::trash/$1", ['filter' => "permission:$r.delete"]);
        $routes->post("$r/(:num)/restore", "Admin\\$c::restore/$1", ['filter' => "permission:$r.delete"]);
        $routes->post("$r/(:num)/delete", "Admin\\$c::destroy/$1", ['filter' => "permission:$r.delete"]);
    }

    // Kategori
    $routes->get('categories', 'Admin\Categories::index', ['filter' => 'permission:posts.view']);
    $routes->post('categories/store', 'Admin\Categories::store', ['filter' => 'permission:posts.edit']);
    $routes->post('categories/(:num)/delete', 'Admin\Categories::delete/$1', ['filter' => 'permission:posts.edit']);

    // Modul yang belum dibuat
    $routes->get('soon/(:segment)', 'Admin\Soon::show/$1');

    // Ganti password
    $routes->get('password', 'Admin\Password::index');
    $routes->post('password', 'Admin\Password::update');

    // Manajemen pengguna
    $routes->get('users', 'Admin\Users::index', ['filter' => 'permission:users.view']);
    $routes->get('users/create', 'Admin\Users::create', ['filter' => 'permission:users.create']);
    $routes->post('users/store', 'Admin\Users::store', ['filter' => 'permission:users.create']);
    $routes->get('users/(:num)/edit', 'Admin\Users::edit/$1', ['filter' => 'permission:users.edit']);
    $routes->post('users/(:num)/update', 'Admin\Users::update/$1', ['filter' => 'permission:users.edit']);
    $routes->post('users/(:num)/delete', 'Admin\Users::delete/$1', ['filter' => 'permission:users.delete']);

    // Role & hak akses
    $routes->get('roles', 'Admin\Roles::index', ['filter' => 'permission:users.manage']);
    $routes->get('roles/(:num)/edit', 'Admin\Roles::edit/$1', ['filter' => 'permission:users.manage']);
    $routes->post('roles/(:num)/update', 'Admin\Roles::update/$1', ['filter' => 'permission:users.manage']);
});

// Website publik
$routes->get('berita', 'Frontend\News::index');
$routes->get('berita/(:segment)', 'Frontend\News::show/$1');
$routes->get('(:segment)', 'Frontend\Page::show/$1'); // halaman dinamis dari CMS
