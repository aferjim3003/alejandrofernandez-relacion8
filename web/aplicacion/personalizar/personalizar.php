<?php
require_once dirname(__DIR__, 2) . '/cabecera.php';

if (!$acceso->hayUsuario()) {
    header('Location: /aplicacion/acceso/login.php');
    exit;
}
if (!$acceso->puedePermiso(1)) {
    paginaError('No tienes permiso para configurar los colores.');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreFondo = (string) ($_POST['color_fondo'] ?? 'blanco');
    $nombreTexto = (string) ($_POST['color_texto'] ?? 'negro');

    if (isset(COLORESFONDO[$nombreFondo]) && isset(COLORESTEXTO[$nombreTexto])) {
        setcookie('color_fondo', $nombreFondo, time() + 60 * 60 * 24 * 365, '/');
        setcookie('color_texto', $nombreTexto, time() + 60 * 60 * 24 * 365, '/');
        $_COOKIE['color_fondo'] = $nombreFondo;
        $_COOKIE['color_texto'] = $nombreTexto;
    }
}

$nombreFondo = $_COOKIE['color_fondo'] ?? 'blanco';
$nombreTexto = $_COOKIE['color_texto'] ?? 'negro';
$fondo = COLORESFONDO[$nombreFondo] ?? 'white';
$texto = COLORESTEXTO[$nombreTexto] ?? 'black';

inicioCabecera('Configurar colores');
?>
<style>
    #documento { background-color: <?php echo htmlspecialchars($fondo); ?>; color: <?php echo htmlspecialchars($texto); ?>; }
</style>
<?php
finCabecera();
inicioCuerpo('Configurar colores', array(
    array('TEXTO' => 'Inicio', 'LINK' => '/index.php'),
    array('TEXTO' => 'Personalización', 'LINK' => '/aplicacion/personalizar/index.php'),
    array('TEXTO' => 'Configurar')
));
?>
<h2>Selecciona los colores</h2>
<form method="post">
    <label>Color de fondo:
        <select name="color_fondo">
            <?php foreach (COLORESFONDO as $nombre => $css) : ?>
                <option value="<?php echo htmlspecialchars($nombre); ?>" <?php echo $nombre === $nombreFondo ? 'selected' : ''; ?>><?php echo htmlspecialchars($nombre); ?></option>
            <?php endforeach; ?>
        </select>
    </label><br>
    <label>Color del texto:
        <select name="color_texto">
            <?php foreach (COLORESTEXTO as $nombre => $css) : ?>
                <option value="<?php echo htmlspecialchars($nombre); ?>" <?php echo $nombre === $nombreTexto ? 'selected' : ''; ?>><?php echo htmlspecialchars($nombre); ?></option>
            <?php endforeach; ?>
        </select>
    </label><br>
    <button type="submit">Guardar colores</button>
</form>
<?php
finCuerpo();
