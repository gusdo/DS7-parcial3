<?php

class Firma {

    public static function generar($data) {

        $cadena = $data["salario"] .
                  $data["colaborador_id"] .
                  $data["tipo_empleado_id"] .
                  $data["ocupacion_id"] .
                  $data["fecha_inicio"];

        return hash("sha256", $cadena);
    }
}