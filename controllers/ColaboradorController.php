<?php

require_once "models/Colaboradores.php";
require_once "utilidades/Sanitizar.php";
require_once "utilidades/Validator.php";

class ColaboradorController {

    public function store() {

        $data = [
            "identidad" => Sanitizar::text($_POST["identidad"] ?? ''),
            "nombre" => ucfirst(Sanitizar::text($_POST["nombre"] ?? '')),
            "apellido" => ucfirst(Sanitizar::text($_POST["apellido"] ?? '')),
            "edad" => Sanitizar::number($_POST["edad"] ?? 0),
            "sexo" => $_POST["sexo"] ?? 0,
            "sangre" => $_POST["sangre"] ?? 0,
            "nacionalidad" => Sanitizar::text($_POST["nacionalidad"] ?? ''),
            "ruta" => $_POST["ruta"] ?? 0,
            "correo" => Sanitizar::email($_POST["correo"] ?? ''),
            "celular" => Sanitizar::number($_POST["celular"] ?? 0)
        ];

        if (!Validator::required($data["identidad"]) ||
            !Validator::required($data["nombre"]) ||
            !Validator::email($data["correo"])) {
            die("Error de validación");
        }

        $model = new Colaborador();
        $model->insertar($data);

        echo "✔ Colaborador guardado correctamente";
    }
}