<?php


require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../routes/web.php';
//  get_declared_classes -> all class check
// var_dump(get_declared_classes());



// if else conditions 
//  $request = isset($_GET['url']) ? rtrim($_GET['url'], '/') : ''; 

// if(array_key_exists($request , $routes)){
// @ base kola array make 
//    $route = explode('@',$routes[$request]);
//    $controllerName = $route[0];
//    $methodName = $route[1];
//    $controller = new $controllerName();
//   $controller -> $methodName();
// }else{
//     echo "404 not found";
// }


//!  another way 

//* file path check 
$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$method = $_SERVER['REQUEST_METHOD'];

if (isset($routes[$method][$url])) {
    // @ base kola array url make 
    // list hoy $controller = var , $action = value
    list($controller, $action) = explode('@', $routes[$method][$url]);

   require_once __DIR__ . '/../app/controllers/' . $controller .'.php' ;

    $controllerInstance = new $controller;

    $controllerInstance->$action();
}else{
    http_response_code(404);
    echo("404 Page Not Found");
}

