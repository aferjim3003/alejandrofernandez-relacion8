<?php
/**
 * Mantiene el usuario validado dentro de la sesión.
 */
class Acceso
{
    private bool $_validado = false;
    private string $_nick = "";
    private string $_nombre = "";
    private array $_permisos = array();

    public function __set(string $nombre, mixed $valor): void
    {
        throw new Exception('No existe la propiedad ' . $nombre);
    }

    public function __get(string $nombre): mixed
    {
        throw new Exception('No existe la propiedad ' . $nombre);
    }

    public function __isset(string $nombre): bool
    {
        return false;
    }

    public function __unset(string $nombre): void
    {
        throw new Exception('No existe la propiedad ' . $nombre);
    }

    public function __construct()
    {
        $this->recogerDeSesion();
    }

    private function escribirASesion(): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return false;
        }

        if ($this->_validado) {
            $_SESSION["acceso"] = array(
                "validado" => true,
                "nick" => $this->_nick,
                "nombre" => $this->_nombre,
                "permisos" => $this->_permisos
            );
        } else {
            $_SESSION["acceso"] = array("validado" => false);
        }
        return true;
    }

    private function recogerDeSesion(): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE || !isset($_SESSION["acceso"]["validado"]) || !$_SESSION["acceso"]["validado"]) {
            $this->_validado = false;
            $this->_nick = "";
            $this->_nombre = "";
            $this->_permisos = array();
            return true;
        }

        $this->_validado = true;
        $this->_nick = (string) ($_SESSION["acceso"]["nick"] ?? "");
        $this->_nombre = (string) ($_SESSION["acceso"]["nombre"] ?? "");
        $this->_permisos = (array) ($_SESSION["acceso"]["permisos"] ?? array());
        return true;
    }

    public function registrarUsuario(string $nick, string $nombre, array $permisos): bool
    {
        $this->_validado = $nick !== "";
        $this->_nick = $nick;
        $this->_nombre = $nombre;
        $this->_permisos = $permisos;
        return $this->escribirASesion();
    }

    public function quitarRegistroUsuario(): bool
    {
        $this->_validado = false;
        $this->_nick = "";
        $this->_nombre = "";
        $this->_permisos = array();
        return $this->escribirASesion();
    }

    public function hayUsuario(): bool
    {
        return $this->_validado;
    }

    public function puedePermiso(int $numero): bool
    {
        return $this->_validado && isset($this->_permisos[$numero]) && (bool) $this->_permisos[$numero];
    }

    public function getNick(): string|false
    {
        return $this->_validado ? $this->_nick : false;
    }

    public function getNombre(): string|false
    {
        return $this->_validado ? $this->_nombre : false;
    }
}
