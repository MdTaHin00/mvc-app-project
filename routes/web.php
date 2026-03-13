<?php


//* routes path 
// $routes = [
//     ''=>'HomeController@index',
//     'home'=>'HomeController@home',
//     'about'=>'HomeController@about',
//     'contact'=>'HomeController@contact',
//     'hero_layout'=>'HomeController@hero_layout',
//     'user/register' => "HomeController@register",
//     'user/login' => "HomeController@login",

//     ];


//!   another way 

$routes = [
    "GET" => [
        '/' => 'HomeController@index',
        '/home' => 'HomeController@home',
        '/about' => 'HomeController@about',
        '/contact' => 'HomeController@contact',
        '/user/register' => 'HomeController@register',
        '/user/login' => 'HomeController@login',
        '/dashboard' => 'HomeController@dashboard',
        '/logout' => 'HomeController@logout',
        '/admin' => 'HomeController@admin',
    ],
    "POST" => [
      '/user/register'=>'UserController@registerUser',
      '/user/login'=>'UserController@loginUser',
      
    ]
];
