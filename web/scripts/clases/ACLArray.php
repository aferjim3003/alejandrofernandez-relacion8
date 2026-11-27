<?php
/**
 * Implementación de la ACL basada en arrays en memoria.
 */
class ACLArray extends ACLBase
{
    private array $_roles = array();
    private array $_usuarios = array();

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
        $this->anadirRole("normales", array(1 => true));
        $this->anadirRole("administradores", array(1 => true, 2 => true));
        $this->anadirUsuario("Alumno del curso", "alumno", "alum", $this->getCodRole("normales") ?: 0);
        $this->anadirUsuario("Profesor del curso", "profesor", "profe", $this->getCodRole("administradores") ?: 0);
        $this->anadirUsuario("Usuario 2DAW", "2daw", "2daw", $this->getCodRole("administradores") ?: 0);
    }

    private function permisosVacios(): array
    {
        $permisos = array();
        for ($i = 1; $i <= 10; $i++) {
            $permisos[$i] = false;
        }
        return $permisos;
    }

    public function anadirRole(string $nombre, array $permisos = array()): bool
    {
        $nombre = mb_strtolower(trim($nombre));
        if ($nombre === "" || $this->getCodRole($nombre) !== false) {
            return false;
        }

        $per = $this->permisosVacios();
        foreach ($permisos as $numero => $valor) {
            if (is_int($numero) && $numero >= 1 && $numero <= 10) {
                $per[$numero] = (bool) $valor;
            }
        }

        $codigo = empty($this->_roles) ? 1 : max(array_keys($this->_roles)) + 1;
        $this->_roles[$codigo] = array("cod" => $codigo, "nombre" => $nombre, "permisos" => $per);
        return true;
    }

    public function getCodRole(string $nombre): int|false
    {
        $nombre = mb_strtolower(trim($nombre));
        foreach ($this->_roles as $role) {
            if ($role["nombre"] === $nombre) {
                return (int) $role["cod"];
            }
        }
        return false;
    }

    public function existeRole(int $codRole): bool
    {
        return isset($this->_roles[$codRole]);
    }

    public function getPermisosRole(int $codRole): array|false
    {
        return $this->existeRole($codRole) ? $this->_roles[$codRole]["permisos"] : false;
    }

    public function getPermisoRole(int $codRole, int $numero): bool
    {
        if ($numero < 1 || $numero > 10 || !$this->existeRole($codRole)) {
            return false;
        }
        return $this->_roles[$codRole]["permisos"][$numero];
    }

    public function anadirUsuario(string $nombre, string $nick, string $contrasena, int $codRole): bool
    {
        $nick = mb_strtolower(trim($nick));
        if ($nick === "" || $contrasena === "" || $this->existeUsuario($nick) || !$this->existeRole($codRole)) {
            return false;
        }

        $codigo = empty($this->_usuarios) ? 1 : max(array_keys($this->_usuarios)) + 1;
        $this->_usuarios[$codigo] = array(
            "cod" => $codigo,
            "nick" => $nick,
            "nombre" => $nombre,
            "contrasenia" => password_hash($contrasena, PASSWORD_BCRYPT),
            "cod_role" => $codRole,
            "borrado" => false
        );
        return true;
    }

    public function getCodUsuario(string $nick): int|false
    {
        $nick = mb_strtolower(trim($nick));
        foreach ($this->_usuarios as $usuario) {
            if ($usuario["nick"] === $nick) {
                return (int) $usuario["cod"];
            }
        }
        return false;
    }

    public function existeCodUsuario(int $codUsuario): bool
    {
        return isset($this->_usuarios[$codUsuario]);
    }

    public function existeUsuario(string $nick): bool
    {
        return $this->getCodUsuario($nick) !== false;
    }

    public function esValido(string $nick, string $contrasena): bool
    {
        $codigo = $this->getCodUsuario($nick);
        if ($codigo === false || $this->getBorrado($codigo)) {
            return false;
        }
        return password_verify($contrasena, $this->_usuarios[$codigo]["contrasenia"]);
    }

    public function getPermiso(int $codUsuario, int $numero): bool
    {
        if (!$this->existeCodUsuario($codUsuario) || $this->getBorrado($codUsuario)) {
            return false;
        }
        return $this->getPermisoRole($this->_usuarios[$codUsuario]["cod_role"], $numero);
    }

    public function getPermisos(int $codUsuario): array|false
    {
        if (!$this->existeCodUsuario($codUsuario) || $this->getBorrado($codUsuario)) {
            return false;
        }
        return $this->getPermisosRole($this->_usuarios[$codUsuario]["cod_role"]);
    }

    public function getNombre(int $codUsuario): string|false
    {
        return $this->existeCodUsuario($codUsuario) ? $this->_usuarios[$codUsuario]["nombre"] : false;
    }

    public function getBorrado(int $codUsuario): bool
    {
        return $this->existeCodUsuario($codUsuario) ? (bool) $this->_usuarios[$codUsuario]["borrado"] : true;
    }

    public function getUsuarioRole(int $codUsuario): int|false
    {
        return $this->existeCodUsuario($codUsuario) ? (int) $this->_usuarios[$codUsuario]["cod_role"] : false;
    }

    public function setNombre(int $codUsuario, string $nombre): bool
    {
        if (!$this->existeCodUsuario($codUsuario)) {
            return false;
        }
        $this->_usuarios[$codUsuario]["nombre"] = $nombre;
        return true;
    }

    public function setContrasenia(int $codUsuario, string $contrasenia): bool
    {
        if (!$this->existeCodUsuario($codUsuario) || $contrasenia === "") {
            return false;
        }
        $this->_usuarios[$codUsuario]["contrasenia"] = password_hash($contrasenia, PASSWORD_BCRYPT);
        return true;
    }

    public function setBorrado(int $codUsuario, bool $borrado): bool
    {
        if (!$this->existeCodUsuario($codUsuario)) {
            return false;
        }
        $this->_usuarios[$codUsuario]["borrado"] = $borrado;
        return true;
    }

    public function setUsuarioRole(int $codUsuario, int $role): bool
    {
        if (!$this->existeCodUsuario($codUsuario) || !$this->existeRole($role)) {
            return false;
        }
        $this->_usuarios[$codUsuario]["cod_role"] = $role;
        return true;
    }

    public function dameUsuarios(): array
    {
        $usuarios = array();
        foreach ($this->_usuarios as $usuario) {
            $usuarios[$usuario["cod"]] = $usuario["nick"];
        }
        return $usuarios;
    }

    public function dameRoles(): array
    {
        $roles = array();
        foreach ($this->_roles as $role) {
            $roles[$role["cod"]] = $role["nombre"];
        }
        return $roles;
    }
}
