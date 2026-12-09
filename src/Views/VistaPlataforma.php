<?php

namespace Views;

class VistaPlataforma
{
    public function mostrarEstudiantes(array $estudiantes)
    {
        $resultado = "<h2 style='color: green;'>Estudiantes</h2>";

        foreach ($estudiantes as $estudiante) {
            $resultado .= $estudiante->mostrarInfo() . "<br>";
        }

        return $resultado . "<br>";
    }

    public function mostrarDocentes(array $docentes)
    {
        $resultado = "<h2 style='color: green;'>Docente</h2>";

        foreach ($docentes as $docente) {
            $resultado .= $docente->mostrarInfo() . "<br>";
        }

        return $resultado . "<br>";
    }

    public function mostrarAdministrativos(array $administrativos)
    {
        $resultado = "<h2 style='color: green;'>Personal Administrativo</h2>";

        foreach ($administrativos as $administrativo) {
            $resultado .= $administrativo->mostrarInfo() . "<br>";
        }

        return $resultado . "<br>";
    }

    public function mostrarCursos(array $cursos)
    {
        $resultado = "<h2 style='color: green;'>Cursos</h2>";

        foreach ($cursos as $curso) {
            $nombreDocente = $curso->getDocente() ? $curso->getDocente()->getNombre() : "Sin asignar";
            $resultado .= "Curso: " . $curso->getNombre() . " | Docente: " . $nombreDocente . "<br>";

            foreach ($curso->getEstudiantes() as $estudiante) {
                $promedio = number_format($curso->calcularPromedio($estudiante), 1);
                $resultado .= "- " . $estudiante->getNombre() . " | Promedio: " . $promedio . "<br>";
            }

            $resultado .= "<br>";
        }

        return $resultado;
    }
}