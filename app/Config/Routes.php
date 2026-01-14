<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Login::index');
$routes->get('home', 'Home::index');
$routes->get('home/user', 'Home::user');
$routes->get('profile', 'Home::profile');
$routes->post('profile/update', 'Home::updateProfile');
$routes->get('/login', 'Login::index');
$routes->post('/login/aksi_login', 'Login::aksi_login'); 

$routes->get('/user', 'User::index');
$routes->get('/user/edit/(:num)', 'User::edit_user/$1');
$routes->get('/user/tambah', 'User::tambah');
$routes->post('/user/simpan', 'User::simpan');
$routes->get('/user/detail/(:num)', 'User::detail/$1');

$routes->get('yourpage', 'Yourpage::index');
$routes->get('yourpage/detail/(:num)', 'Yourpage::detail/$1');
$routes->post('yourpage/like', 'Yourpage::like');
$routes->post('yourpage/komentar', 'Yourpage::komentar');
$routes->post('yourpage/komentar/delete', 'Yourpage::deleteKomentar');

$routes->get('/album', 'album::index');
$routes->post('album/store', 'album::store');
$routes->get('album/delete/(:num)', 'album::delete/$1');

$routes->get('/foto/(:num)', 'Foto::index/$1');
$routes->get('foto/create/(:num)', 'Foto::create/$1');
$routes->post('foto/store', 'Foto::store');
$routes->get('foto/detail/(:num)', 'Foto::detail/$1');
$routes->post('foto/like', 'Foto::like');
$routes->post('foto/komentar', 'Foto::komentar');
$routes->post('foto/delete-komentar', 'Foto::deleteKomentar');
$routes->get('foto/delete/(:num)', 'Foto::delete/$1');

$routes->get('/logout', 'Logout::index');
$routes->get('/register', 'Register::index');
$routes->post('/register/aksi_register', 'Register::aksi_register'); 
$routes->post('/register/kirimWAAktivasi', 'Register::kirimWAAktivasi');


$routes->get('/csrf-refresh', function() {
    return json_encode([
        'csrf_hash' => csrf_hash()
    ]);
});
