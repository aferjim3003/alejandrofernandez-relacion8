<?php
require_once dirname(__DIR__, 2) . '/cabecera.php';

if (!$acceso->hayUsuario()) {
    header('Location: /aplicacion/acceso/login.php');
    exit;
}

$textos = isset($_SESSION['textos']) && is_array($_SESSION['textos']) ? $_SESSION['textos'] : array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['registrar'])) {
        $texto = trim((string) ($_POST['texto'] ?? ''));
        if ($texto !== '') {
            $textos[] = new RegistroTexto($texto);
            $_SESSION['textos'] = $textos;
        }
    } elseif (isset($_POST['limpiar'])) {
        $textos = array();
        $_SESSION['textos'] = array();
    }
}

inicioCabecera('Registro de textos');
finCabecera();
inicioCuerpo('Registro de textos', array(
    array('TEXTO' => 'Inicio', 'LINK' => '/index.php'),
    array('TEXTO' => 'Mis textos')
));
?>
<h2>Textos registrados</h2>
<form method="post" class="for_texto">
    <label for="texto">Texto:</label>
    <input type="text" id="texto" name="texto" maxlength="500" required>
    <button type="submit" name="registrar" value="1">Registrar</button>
</form>

<form method="post">
    <button type="submit" name="limpiar" value="1">Limpiar</button>
</form>

<label for="lista_textos">Historial:</label>
<textarea id="lista_textos" rows="12" cols="80" readonly><?php
foreach ($textos as $registro) {
    if ($registro instanceof RegistroTexto) {
        echo $registro->getTexto() . ' [' . $registro->getFecha()->format('d/m/Y H:i:s') . ']' . PHP_EOL;
    }
}
?></textarea>
<?php
finCuerpo();
