<?php
/**
 * Representa un texto registrado por el usuario y su fecha/hora.
 */
class RegistroTexto
{
    private string $_texto;
    private DateTime $_fecha;

    public function __construct(string $texto)
    {
        $this->_texto = $texto;
        $this->_fecha = new DateTime("now");
    }

    public function getTexto(): string
    {
        return $this->_texto;
    }

    public function getFecha(): DateTime
    {
        return $this->_fecha;
    }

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
}
