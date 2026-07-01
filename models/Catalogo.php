<?php

class Catalogo {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function ocupaciones() {
        return $this->conn->query("SELECT * FROM cat_ocupaciones")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function planillas() {
        return $this->conn->query("SELECT * FROM cat_planilla")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function rutas() {
        return $this->conn->query("SELECT * FROM cat_rutas")->fetchAll(PDO::FETCH_ASSOC);
    }
}