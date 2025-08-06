<?php

// Lib loader
require_once 'Lib/Catalogo/Core/ClassLoader.php';
$al= new Catalogo\Core\ClassLoader;
$al->addNamespace('Catalogo', 'Lib/Catalogo');
$al->register();

// App loader
require_once 'Lib/Catalogo/Core/AppLoader.php';
$al= new Catalogo\Core\AppLoader;
$al->addDirectory('App/Control');
$al->addDirectory('App/Model');
$al->register();

$loader = require 'vendor/autoload.php';
$loader->register();

use Catalogo\Session\Session;

$content = '';

new Session;
if (Session::getValue('logged')) {
    $template = file_get_contents('App/Templates/template.html');
    $class = '';
}
else {
    $template = file_get_contents('App/Templates/login.html');
    $class = 'LoginForm';
}

if (isset($_GET['class']) AND Session::getValue('logged'))
{
    $class = $_GET['class'];
}

if (class_exists($class))
{
    try
    {
        $pagina = new $class;
        ob_start();
        $pagina->show();
        $content = ob_get_contents();
        ob_end_clean();
    }
    catch (Exception $e)
    {
        $content = $e->getMessage() . '<br>' .$e->getTraceAsString();
    }
}

$output = str_replace('{content}', $content, $template);
$output = str_replace('{class}',   $class, $output);
echo $output;
