<?php

require __DIR__ . '/core/autoload.php';
require __DIR__ . '/core/session.php';
require __DIR__ . '/config/config.php';

$url = $_GET['url'] ?? 'user/register';
$urlPart = explode('/',trim($url,'/'));
$controllerName = ucfirst($urlPart[0]).'Controller';
$method = $urlPart[1] ?? 'register';
$id = $urlPart[2] ?? null;
$controllerFille = __DIR__ . '/controllers/' . $controllerName . '.php';
if (!file_exists($controllerFille)) {
    die('La controller '.$controllerName.' est introuvable');
}
// echo $controllerFille;
require_once $controllerFille;
$controller = new $controllerName();
if (!method_exists($controller,$method)) {
    die("La methode $method est introuvable dans $controllerName");
}
$controller->$method($id);