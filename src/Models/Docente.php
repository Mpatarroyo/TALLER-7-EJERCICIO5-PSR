<?php

namespace Models;

class Docente extends Persona
{
    public function registrarCalificacion(Curso $curso, Estudiante $estudiante, float $calificacion)
    {
        $curso->agregarCalificacion($estudiante, $calificacion);
    }

    public function mostrarInfo()
    {
        return "Docente: " . $this->nombre . " | Documento: " . $this->documento . " | Correo: " . $this->correo;
    }
}
