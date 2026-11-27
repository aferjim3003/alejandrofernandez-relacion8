<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');

date_default_timezone_set('Europe/Berlin');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

define('RUTABASE', dirname(__FILE__));
define('MODO_TRABAJO', 'desarrollo');

define('COLORESTEXTO', array(
    'negro' => 'black',
    'blanco' => 'white',
    'azul' => 'blue',
    'rojo' => 'red',
    'verde' => 'green'
));

define('COLORESFONDO', array(
    'blanco' => 'white',
    'rojo' => 'red',
    'verde' => 'green',
    'azul' => 'blue',
    'amarillo' => 'yellow',
    'negro' => 'black'
));

spl_autoload_register(function (string $clase): void {
    $rutas = array(
        RUTABASE . '/scripts/clases/' . $clase . '.php',
        RUTABASE . '/aplicacion/clases/' . $clase . '.php'
    );

    foreach ($rutas as $fichero) {
        if (file_exists($fichero)) {
            require_once $fichero;
            return;
        }
    }
});

require_once RUTABASE . '/aplicacion/plantilla/plantilla.php';

$acl = new ACLArray();
$acceso = new Acceso();
