<?php

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];
$routes = [
    '/' => "controllers/index.php",
    '/about' => "controllers/about.php",
    '/contact' => "controllers/contact.php",
];


// $uri = $_SERVER['REQUEST_URI'];


// if ($uri === '/') {
//     require 'controllers/index.php';
// } else if ($uri === "/about") {
//     require 'controllers/about.php';
// } else if ($uri === "/contact") {
//     require 'controllers/contact.php';
// }

function routeToController($uri, $routes) {
if (array_key_exists($uri, $routes)) {
    require $routes[$uri];
} else {
    abort();
}
}

function abort()
{
    http_response_code(404);
    require("views/404.php");
    die();
}

routeToController($uri, $routes);