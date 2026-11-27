<?php
/**
 * Contrato común para las listas de control de acceso.
 */
abstract class ACLBase
{
    abstract public function anadirRole(string $nombre, array $permisos = array()): bool;
    abstract public function getCodRole(string $nombre): int|false;
    abstract public function existeRole(int $codRole): bool;
    abstract public function getPermisosRole(int $codRole): array|false;
    abstract public function getPermisoRole(int $codRole, int $numero): bool;

    abstract public function anadirUsuario(string $nombre, string $nick, string $contrasena, int $codRole): bool;
    abstract public function getCodUsuario(string $nick): int|false;
    abstract public function existeCodUsuario(int $codUsuario): bool;
    abstract public function existeUsuario(string $nick): bool;
    abstract public function esValido(string $nick, string $contrasena): bool;

    abstract public function getPermiso(int $codUsuario, int $numero): bool;
    abstract public function getPermisos(int $codUsuario): array|false;
    abstract public function getNombre(int $codUsuario): string|false;
    abstract public function getBorrado(int $codUsuario): bool;
    abstract public function getUsuarioRole(int $codUsuario): int|false;

    abstract public function setNombre(int $codUsuario, string $nombre): bool;
    abstract public function setContrasenia(int $codUsuario, string $contrasenia): bool;
    abstract public function setBorrado(int $codUsuario, bool $borrado): bool;
    abstract public function setUsuarioRole(int $codUsuario, int $role): bool;

    abstract public function dameUsuarios(): array;
    abstract public function dameRoles(): array;
}
