<?php

$router->get('/', function () {
    return redirect('/posts/create');
});

// Register & Login (untuk mendapatkan token JWT)
$router->get('/register', 'AuthController@registerForm');
$router->post('/register', 'AuthController@register');
$router->get('/login', 'AuthController@loginForm');
$router->post('/login', 'AuthController@login');
$router->post('/logout', 'AuthController@logout');

// Sesuai modul
$router->get('/posts/get-request-json', 'PostsController@getRequestJson');
$router->get('/posts/post-request-json', 'PostsController@postRequestJson');

// Form client
$router->get('/posts/create', 'PostsController@create');
$router->post('/posts/store', 'PostsController@store');
