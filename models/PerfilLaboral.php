<?php

require_once "config/Database.php";

class PerfilLaboral {

    private $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    public function insertar($data) {

        $sql = "INSERT INTO perfil_laboral
        (colaborador_id, ocupacion_id, tipo_empleado_id, salario, fecha_inicio, fecha_fin, es_activo, empleado_activo, motivo_baja, firma)
        VALUES
        (:colaborador_id, :ocupacion_id, :tipo_empleado_id, :salario, :fecha_inicio, :fecha_fin, :es_activo, :empleado_activo, :motivo_baja, :firma)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            "colaborador_id" => $data["colaborador_id"],
            "ocupacion_id" => $data["ocupacion_id"],
            "tipo_empleado_id" => $data["tipo_empleado_id"],
            "salario" => $data["salario"],
            "fecha_inicio" => $data["fecha_inicio"],
            "fecha_fin" => $data["fecha_fin"],
            "es_activo" => $data["es_activo"],
            "empleado_activo" => $data["empleado_activo"],
            "motivo_baja" => $data["motivo_baja"],
            "firma" => $data["firma"]
        ]);
    }
}