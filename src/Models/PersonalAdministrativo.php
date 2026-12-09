<?php

namespace Models;

class PersonalAdministrativo extends Persona
{
    private $cargo;

    public function __construct(string $nombre, string $documento, string $correo, string $cargo)
    {
        parent::__construct($nombre, $documento, $correo);
        $this->cargo = $cargo;
    }

    public function getCargo()
    {
        return $this->cargo;
    }

    public function setCargo($cargo)
    {
        $this->cargo = $cargo;
    }

    public function gestionarProceso(string $proceso)
    {
        return $this->nombre . " (" . $this->cargo . ") gestionó: " . $proceso;
    }

    public function mostrarInfo()
    {
        return "Personal administrativo: " . $this->nombre . " | Cargo: " . $this->cargo . " | Documento: " . $this->documento . " | Correo: " . $this->correo;
    }
}
