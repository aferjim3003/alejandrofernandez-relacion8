<?php
require_once __DIR__ . '/cabecera.php';

// Controlador: contador almacenado mediante cookie.
$visitas = isset($_COOKIE['visitas_relacion8']) ? (int) $_COOKIE['visitas_relacion8'] : 0;
$visitas++;
setcookie('visitas_relacion8', (string) $visitas, time() + 60 * 60 * 24 * 365, '/');

$nombreFondo = $_COOKIE['color_fondo'] ?? 'blanco';
$nombreTexto = $_COOKIE['color_texto'] ?? 'negro';
$fondo = COLORESFONDO[$nombreFondo] ?? 'white';
$texto = COLORESTEXTO[$nombreTexto] ?? 'black';

$barra = array(
    array('TEXTO' => 'Inicio', 'LINK' => '/index.php')
);

inicioCabecera('Relación 8');
?>
<style>
    #documento { background-color: <?php echo htmlspecialchars($fondo); ?>; color: <?php echo htmlspecialchars($texto); ?>; }
</style>
<?php
finCabecera();
inicioCuerpo('Relación 8: Sesiones y seguridad', $barra);

// Vista
?>
<h1>Bienvenido</h1>
<p>Esta aplicación utiliza cookies, sesiones y una lista de control de acceso.</p>
<p>Has visitado esta página <strong><?php echo $visitas; ?></strong> veces.</p>
<?php
finCuerpo();