<?php

require_once "../config/Database.php";
require_once "../models/Reporte.php";

class ReporteController {

    private $model;

    public function __construct($db) {
        $this->model = new Reporte($db);
    }

    public function index() {

    $data = $this->model->obtenerReporte();

    include "../views/reporte.php";
}

    public function exportExcel() {

    $data = $this->model->obtenerReporte();

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=reporte_colaboradores.xls");

    echo "ID\tIdentidad\tNombre\tApellido\tSalario\tInicio\tFin\tEstado\n";

    foreach ($data as $row) {

        $estado = ($row['es_activo'] == 1) ? "ACTIVO" : "INACTIVO";

        echo $row['id']."\t".
             $row['identidad']."\t".
             $row['nombre']."\t".
             $row['apellido']."\t".
             $row['salario']."\t".
             $row['fecha_inicio']."\t".
             $row['fecha_fin']."\t".
             $estado."\n";
    }
}
}