<?php

class Reporte {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function obtenerReporte() {

        $sql = "SELECT 
                    c.id,
                    c.identidad,
                    c.nombre,
                    c.apellido,
                    pl.salario,
                    pl.fecha_inicio,
                    pl.fecha_fin,
                    pl.es_activo,
                    pl.empleado_activo,
                    pl.firma
                FROM colaborador c
                INNER JOIN perfil_laboral pl ON c.id = pl.id_colaborador";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}