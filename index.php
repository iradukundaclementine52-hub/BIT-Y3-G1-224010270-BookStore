<?php
// Front controller: index.php?r=controller/action
require __DIR__ . '/app/bootstrap.php';

$route = $_GET['r'] ?? 'home/index';
if (!is_string($route) || !preg_match('#^([a-z]+)/([a-z]+)$#', $route, $m)) {
    $route = 'home/notfound';
    $m = [$route, 'home', 'notfound'];
}

$class  = ucfirst($m[1]) . 'Controller';
$method = $m[2] . 'Action';

if (!class_exists($class) || !is_subclass_of($class, 'Controller') || !method_exists($class, $method)) {
    $class  = 'HomeController';
    $method = 'notfoundAction';
}

(new $class())->$method();
