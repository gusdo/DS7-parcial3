<?php

require_once "config/Database.php";

class Colaborador {

    private $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    public function insertar($data) {

        $sql = "INSERT INTO datospersonales
        (Identidad, Nombre, Apellido, Edad, Sexo, TipoSangre, Nacionalidad, Ruta, Correo, Celular)
        VALUES
        (:identidad, :nombre, :apellido, :edad, :sexo, :sangre, :nacionalidad, :ruta, :correo, :celular)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            "identidad" => $data["identidad"],
            "nombre" => $data["nombre"],
            "apellido" => $data["apellido"],
            "edad" => $data["edad"],
            "sexo" => $data["sexo"],
            "sangre" => $data["sangre"],
            "nacionalidad" => $data["nacionalidad"],
            "ruta" => $data["ruta"],
            "correo" => $data["correo"],
            "celular" => $data["celular"]
        ]);
    }
}