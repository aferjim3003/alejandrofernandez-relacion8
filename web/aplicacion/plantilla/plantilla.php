<?php

function paginaError(string $mensaje): void
{
    header("HTTP/1.0 404 $mensaje");
    inicioCabecera("Error - Relación 8");
    finCabecera();
    inicioCuerpo("ERROR", array(array("TEXTO" => "Inicio", "LINK" => "/index.php"), array("TEXTO" => "Error")));
    echo '<p class="error">' . htmlspecialchars($mensaje) . '</p>';
    echo '<p><a href="/index.php">Ir a la página principal</a></p>';
    finCuerpo();
}

function inicioCabecera(string $titulo): void
{
    ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo); ?></title>
    <link rel="shortcut icon" href="/favicon.ico">
    <link rel="stylesheet" type="text/css" href="/estilos/base.css">
<?php
}

function finCabecera(): void
{
    ?>
</head>
<?php
}

function inicioCuerpo(string $cabecera, array $barraUbi = array(), bool $puntoSeguro = true): void
{
    global $acceso;
    ?>
<body>
    <div id="documento">
        <header>
            <span id="logo"><a href="/index.php"><img src="/imagenes/logo.png" alt="Logo"></a></span>
            <span id="titulo"><?php echo htmlspecialchars($cabecera); ?></span>
        </header>

        <div id="barraLogin">
            <?php if ($acceso->hayUsuario()) : ?>
                Usuario: <strong><?php echo htmlspecialchars((string) $acceso->getNombre()); ?></strong>
                (<a href="/aplicacion/acceso/loggout.php">Cerrar sesión</a>)
            <?php else : ?>
                <a href="/aplicacion/acceso/login.php">Iniciar sesión</a>
            <?php endif; ?>
        </div>

        <nav id="barraMenu">
            <ul>
                <li><a href="/index.php">Inicio</a></li>
                <?php if ($acceso->hayUsuario()) : ?>
                    <li><a href="/aplicacion/texto/verTextos.php">Mis textos</a></li>
                    <li><a href="/aplicacion/personalizar/index.php">Personalización</a></li>
                    <?php if ($acceso->puedePermiso(1)) : ?>
                        <li><a href="/aplicacion/personalizar/personalizar.php">Configurar colores</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
        </nav>

        <div id="barraUbicacion">
            <?php
            $primero = true;
            foreach ($barraUbi as $elemento) {
                if (!isset($elemento["TEXTO"])) {
                    continue;
                }
                if (!$primero) {
                    echo ' &gt;&gt; ';
                }
                if (!empty($elemento["LINK"])) {
                    echo '<a href="' . htmlspecialchars($elemento["LINK"]) . '">' . htmlspecialchars($elemento["TEXTO"]) . '</a>';
                } else {
                    echo htmlspecialchars($elemento["TEXTO"]);
                }
                $primero = false;
            }
            ?>
        </div>

        <?php if ($puntoSeguro) : ?>
            <div class="enlace-seguro"><a href="/index.php">Volver al inicio</a></div>
        <?php endif; ?>

        <main>
<?php
}

function finCuerpo(): void
{
    ?>
        </main>
        <footer>
            <hr>
            <div>&copy; Alejandro Fernández - Relacion 8</div>
        </footer>
    </div>
</body>
</html>
<?php
}
