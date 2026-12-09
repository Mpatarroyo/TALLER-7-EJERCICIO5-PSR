<?php

namespace Models;

class Curso
{
    private $nombre;
    private $docente;
    private $estudiantes = [];
    private $calificaciones = [];

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function asignarDocente(Docente $docente)
    {
        $this->docente = $docente;
    }

    public function getDocente()
    {
        return $this->docente;
    }

    public function setDocente($docente)
    {
        $this->docente = $docente;
    }

    public function agregarEstudiante(Estudiante $estudiante)
    {
        $this->estudiantes[] = $estudiante;
        $this->calificaciones[$estudiante->getDocumento()] = [];
    }

    public function getEstudiantes()
    {
        return $this->estudiantes;
    }

    public function setEstudiantes($estudiantes)
    {
        $this->estudiantes = $estudiantes;
    }

    public function getCalificaciones()
    {
        return $this->calificaciones;
    }

    public function setCalificaciones($calificaciones)
    {
        $this->calificaciones = $calificaciones;
    }

    public function agregarCalificacion(Estudiante $estudiante, float $calificacion)
    {
        $doc = $estudiante->getDocumento();
        $this->calificaciones[$doc][] = $calificacion;
    }

    public function calcularPromedio(Estudiante $estudiante)
    {
        $doc = $estudiante->getDocumento();
        $listaCalificaciones = $this->calificaciones[$doc] ?? [];
        $cantidad = count($listaCalificaciones);

        if ($cantidad === 0) {
            return 0;
        }

        $suma = 0;
        foreach ($listaCalificaciones as $calificacion) {
            $suma += $calificacion;
        }

        return $suma / $cantidad;
    }

    public function mostrarInfo()
    {
        $resultado = "Curso: " . $this->nombre . " | Docente: " . $this->docente->getNombre() . "<br>";
        foreach ($this->estudiantes as $est) {
            $resultado .= "- " . $est->getNombre() . " | Promedio: " . $this->calcularPromedio($est) . "<br>";
        }
        return $resultado;
    }
}
