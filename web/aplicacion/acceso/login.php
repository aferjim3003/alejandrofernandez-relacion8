<?php
require_once dirname(__DIR__, 2) . '/cabecera.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nick = trim((string) ($_POST['nick'] ?? ''));
    $contrasena = (string) ($_POST['contrasena'] ?? '');

    if ($acl->esValido($nick, $contrasena)) {
        $codigo = $acl->getCodUsuario($nick);
        $nombre = $acl->getNombre($codigo);
        $permisos = $acl->getPermisos($codigo);
        $acceso->registrarUsuario(mb_strtolower($nick), $nombre ?: $nick, is_array($permisos) ? $permisos : array());
        header('Location: /index.php');
        exit;
    }
    $error = 'Nick o contraseña incorrectos.';
}

inicioCabecera('Inicio de sesión');
finCabecera();
inicioCuerpo('Inicio de sesión', array(
    array('TEXTO' => 'Inicio', 'LINK' => '/index.php'),
    array('TEXTO' => 'Login')
));
?>
<h2>Validación de usuario</h2>
<?php if ($error !== '') : ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>
<form method="post">
    <label for="nick">Nick:</label>
    <input type="text" id="nick" name="nick" required><br>
    <label for="contrasena">Contraseña:</label>
    <input type="password" id="contrasena" name="contrasena" required><br>
    <button type="submit">Entrar</button>
</form>
<p>Usuarios de prueba: alumno/alum, profesor/profe y 2daw/2daw.</p>
<?php
finCuerpo();
