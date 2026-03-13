<?php

//* BASE URL 

use FFI\Exception;

function base_url($path = '')
{

//*  BASE_URL -> config folder config file const
    if(defined('BASE_URL')){
        return BASE_URL . ltrim($path,'/');
    };

    //*  https:  or http://
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || $_SERVER['SERVER_PORT'] === 443 ? "https://" : "http://";

    //* jihad.com
    $host = $_SERVER['HTTP_HOST'];

    //* jihad.com/blog
    // $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');

    //* jihad.com/blog/users
    return $protocol . $host . $base .'/' . ltrim($path, '/');
}

//*  base_path 
function base_path($path = ''){
    //* realpath  ->  path |,/ letter delete
    return realpath(__DIR__ . '/../' . '/' .ltrim($path,'/'));
 } 

//*  views_path 
function  views_path($path = ""){
 return base_path('app/views' . '/' . ltrim($path,"/"));
}



function redirect ($path='', $queryParams = []){
    $url = base_url($path);

    // last pathe query 
    if(!empty($queryParams)){
       //*  http_build_query() -> array path query add kola
        $url .= "?" . http_build_query($queryParams);
    }

    header("Location:" . $url);
    exit();
}



function render($view, $data = [], $layout = 'layout')
{
    extract($data);
    ob_start();
    $content = ob_get_clean();

    // require_once __DIR__ . '/views/layout.php';

    require_once views_path( $view . '.php');


    require_once views_path($layout . '.php') ;
}




function config($key){
    $config = require base_path('config/config.php');

    $keys = explode('.',$key);
    $value = $config;

    foreach($keys as $k){
        if(!isset($value[$k])){
            echo ("Config key '{$k}' not found");
        }
        $value = $value[$k];
    }
   return $value;
}

function sanitize($value){
    return htmlspecialchars((strip_tags($value)));
}


function isLoggedIn(){
    return isset($_SESSION['id']);
}

function getUserFullName(){
    if(isset($_SESSION['first_name']) && isset($_SESSION['last_name'])){
        return $_SESSION['first_name'] . ' '. $_SESSION['last_name'];
    }else{
        return $_SESSION['username'] ;
    }
}