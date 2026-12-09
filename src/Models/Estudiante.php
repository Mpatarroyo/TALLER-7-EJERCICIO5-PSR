<?php

namespace Models;

class Estudiante extends Persona
{
    private array $calificaciones = [];

    public function getCalificaciones(): array
    {
        return $this->calificaciones;
    }

    public function setCalificaciones(array $calificaciones): void
    {
        $this->calificaciones = $calificaciones;
    }

    public function inscribirseCurso(Curso $curso)
    {
        $curso->agregarEstudiante($this);
    }

    public function calcularPromedioCurso(string $nombreCurso): float
    {
        if (empty($this->calificaciones[$nombreCurso])) {
            return 0.0;
        }

        return round(array_sum($this->calificaciones[$nombreCurso]) / count($this->calificaciones[$nombreCurso]), 1);
    }

    public function mostrarInfo()
    {
        return "Estudiante: " . $this->nombre . " | Documento: " . $this->documento . " | Correo: " . $this->correo;
    }
}