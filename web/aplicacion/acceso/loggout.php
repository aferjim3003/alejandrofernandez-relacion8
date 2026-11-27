<?php
require_once dirname(__DIR__, 2) . '/cabecera.php';

$acceso->quitarRegistroUsuario();
header('Location: /index.php');
exit;
