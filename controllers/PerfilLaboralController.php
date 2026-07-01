<?php

require_once "models/PerfilLaboral.php";
require_once "utilidades/Firma.php";
require_once "utilidades/Sanitizar.php";

class PerfilLaboralController {

    public function store() {

        $data = [
            "colaborador_id" => $_POST["colaborador_id"] ?? 0,
            "ocupacion_id" => $_POST["ocupacion_id"] ?? 0,
            "tipo_empleado_id" => $_POST["tipo_empleado_id"] ?? 0,
            "salario" => Sanitizar::number($_POST["salario"] ?? 0),
            "fecha_inicio" => $_POST["fecha_inicio"] ?? '',
            "fecha_fin" => $_POST["fecha_fin"] ?? null,
            "es_activo" => $_POST["fecha_fin"] ? 0 : 1,
            "empleado_activo" => $_POST["fecha_fin"] ? 0 : 1,
            "motivo_baja" => $_POST["motivo_baja"] ?? null
        ];

        $data["firma"] = Firma::generar($data);

        $model = new PerfilLaboral();
        $model->insertar($data);

        echo "✔ Perfil laboral guardado correctamente";
    }
}