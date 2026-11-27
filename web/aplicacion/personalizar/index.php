<?php
require_once dirname(__DIR__, 2) . '/cabecera.php';

if (!$acceso->hayUsuario()) {
    header('Location: /aplicacion/acceso/login.php');
    exit;
}

$fondo = COLORESFONDO[$_COOKIE['color_fondo'] ?? 'blanco'] ?? 'white';
$texto = COLORESTEXTO[$_COOKIE['color_texto'] ?? 'negro'] ?? 'black';

inicioCabecera('Personalización');
?>
<style>
    #documento { background-color: <?php echo htmlspecialchars($fondo); ?>; color: <?php echo htmlspecialchars($texto); ?>; }
</style>
<?php
finCabecera();
inicioCuerpo('Personalización', array(
    array('TEXTO' => 'Inicio', 'LINK' => '/index.php'),
    array('TEXTO' => 'Personalización', 'LINK' => '/aplicacion/personalizar/index.php')
));
?>
<h2>Configuración visual</h2>
<p>Los colores actuales están cargados desde las cookies.</p>
<p>Fondo: <strong><?php echo htmlspecialchars($fondo); ?></strong></p>
<p>Texto: <strong><?php echo htmlspecialchars($texto); ?></strong></p>
<?php
if ($acceso->puedePermiso(1)) {
    echo '<p><a class="boton" href="/aplicacion/personalizar/personalizar.php">Cambiar colores</a></p>';
}
finCuerpo();
