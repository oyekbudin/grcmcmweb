<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('test-db', 'TestDb::index');
$routes->get('/', 'Home::index');
//$routes->get('/', 'Blog::index');
$routes->get('blog/(:segment)', 'Blog::detail/$1');
$routes->get('kategori/(:segment)', 'Blog::category/$1');
$routes->get('portfolio/(:segment)', 'Portfolio::detail/$1');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::doLogin');
$routes->get('logout', 'Auth::logout');

$routes->group('admin', ['filter' => 'auth'], function ($routes) {
    $routes->get('posts', 'Admin\Post::index');
    $routes->get('posts/create', 'Admin\Post::create');
    $routes->post('posts/store', 'Admin\Post::store');
    $routes->get('posts/edit/(:num)', 'Admin\Post::edit/$1');
    $routes->post('posts/update/(:num)', 'Admin\Post::update/$1');
    $routes->get('posts/delete/(:num)', 'Admin\Post::delete/$1');
    $routes->get('categories', 'Admin\Category::index');
    $routes->get('categories/create', 'Admin\Category::create');
    $routes->post('categories/store', 'Admin\Category::store');
    $routes->get('categories/delete/(:num)', 'Admin\Category::delete/$1');
    $routes->get('homepage', 'Admin\Homepage::index');
    $routes->post('homepage/section/store', 'Admin\Homepage::storeSection');
    $routes->post('homepage/section/(:num)/item/store', 'Admin\Homepage::storeItem/$1');
    $routes->post('homepage/section/update/(:num)', 'Admin\Homepage::updateSection/$1');
    $routes->post('homepage/item/update/(:num)', 'Admin\Homepage::updateItem/$1');
    $routes->get('homepage/item/delete/(:num)', 'Admin\Homepage::deleteItem/$1');
    $routes->get('homepage/section/up/(:num)', 'Admin\Homepage::moveUp/$1');
    $routes->get('homepage/section/down/(:num)', 'Admin\Homepage::moveDown/$1');
    $routes->get('homepage/section/delete/(:num)', 'Admin\Homepage::deleteSection/$1');
    $routes->post('posts/duplicate/(:num)', 'Admin\Post::duplicate/$1');
    $routes->post('posts/delete/(:num)', 'Admin\Post::delete/$1');
    $routes->get('settings', 'Admin\Settings::index');
    $routes->post('settings/update', 'Admin\Settings::update');
    $routes->post('papan/(:segment)/update', 'Admin\Papan::update/$1');
    $routes->post('papan/(:segment)/store', 'Admin\Papan::store/$1');
    $routes->post('papan/(:segment)/delete/(:num)', 'Admin\Papan::delete/$1/$2');
    $routes->post('upload-image', 'Admin\Upload::image');
});
$routes->get('sitemap.xml', 'Sitemap::index');
$routes->get('sitemap-images.xml', 'Sitemap::images');
