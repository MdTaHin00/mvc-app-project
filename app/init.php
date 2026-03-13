<?php

// session_start -> session first work 
session_start();

$config = require_once __DIR__ . '/../config/config.php';

 //* config file -> code
if(!defined('BASE_URL')){
  define('BASE_URL',$config['app']['base_url']);
}


require_once __DIR__ . '/helpers.php';

spl_autoload_register(function ($class) {
  $paths = [
    __DIR__ . '/controllers/',
    __DIR__ . '/models/',
    __DIR__ . '/middlewares/',
  ];

  foreach ($paths as $path) {
    $file = $path . $class . '.php';
    if (file_exists($file)){
       require_once $file;
       return true; // only return when file found
    }
    return false; // option
  }
});
