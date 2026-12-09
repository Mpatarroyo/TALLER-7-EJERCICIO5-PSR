<?php

namespace Controllers;

use Models\PersonalAdministrativo;
use Models\Curso;
use Models\Docente;
use Models\Estudiante;
use Views\VistaPlataforma;

class PlataformaController
{
    private VistaPlataforma $vista;

    public function __construct(VistaPlataforma $vista)
    {
        $this->vista = $vista;
    }

    public function mostrarPlataforma()
    {
        $estudiantes = [
            new Estudiante("Manuel Elkin Patarroyo", "11016969717", "patarroyo@gmail.com"),
            new Estudiante("Omar Daniel Sanchez", "11086565568", "papelito@gmail.com"),

        ];

        $docentes = [
            new Docente("Fabio Lancero", "155689822", "fabio@gmail.com"),
            new Docente("Silvia Guarin", "945626988", "silviana@gmail.com")
        ];

        $administrativos = [
            new PersonalAdministrativo("Sara Daniela", "11015598485", "saraDaniela@gmail.com", "Subdirectora")
        ];
        $curso1 = new Curso("PHP");
        $curso1->asignarDocente($docentes[0]);

        $curso2 = new Curso("Lengua Extranjera");
        $curso2->asignarDocente($docentes[1]);

        $estudiantes[0]->inscribirseCurso($curso1);
        $estudiantes[1]->inscribirseCurso($curso2);


        $docentes[0]->registrarCalificacion($curso1, $estudiantes[0], 4.5);
        $docentes[0]->registrarCalificacion($curso1, $estudiantes[0], 4.0);
        $docentes[0]->registrarCalificacion($curso1, $estudiantes[0], 5.0);

        $docentes[1]->registrarCalificacion($curso2, $estudiantes[1], 3.5);
        $docentes[1]->registrarCalificacion($curso2, $estudiantes[1], 3.0);
        $docentes[1]->registrarCalificacion($curso2, $estudiantes[1], 4.0);

        $cursos = [$curso1, $curso2];

        $resultado = "";
        $resultado .= $this->vista->mostrarEstudiantes($estudiantes);
        $resultado .= $this->vista->mostrarDocentes($docentes);
        $resultado .= $this->vista->mostrarAdministrativos($administrativos);
        $resultado .= $this->vista->mostrarCursos($cursos);

        return $resultado;

        return $resultado;

        return $resultado;
    }
}
