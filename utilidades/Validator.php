<?php

class Validator {

    public static function requerido($valor) {
        return isset($valor) && trim($valor) !== '';
    }

    public static function email($valor) {
        return filter_var($valor, FILTER_VALIDATE_EMAIL);
    }

    public static function numero($valor) {
        return is_numeric($valor);
    }
}