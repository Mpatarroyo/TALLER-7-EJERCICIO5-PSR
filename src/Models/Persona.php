<?php

namespace Models;

abstract class Persona
{
    protected $nombre;
    protected $documento;
    protected $correo;
    private static $totalPersonas = 0;

    public function __construct(string $nombre, string $documento, string $correo)
    {
        $this->nombre = $nombre;
        $this->documento = $documento;
        $this->correo = $correo;
        Persona::$totalPersonas++;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function getDocumento()
    {
        return $this->documento;
    }

    public function setDocumento($documento)
    {
        $this->documento = $documento;
    }

    public function getCorreo()
    {
        return $this->correo;
    }

    public function setCorreo($correo)
    {
        $this->correo = $correo;
    }

    public static function validarDocumento(string $documento)
    {
        return ctype_digit($documento);
    }

    public function validarCorreo()
    {
        return filter_var($this->correo, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function getTotalPersonas()
    {
        return Persona::$totalPersonas;
    }

    abstract public function mostrarInfo();
}
