<?php

class Sanitizar {

    public static function text($value) {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }

    public static function number($value) {
        return intval($value ?? 0);
    }

    public static function email($value) {
        return filter_var($value ?? '', FILTER_SANITIZE_EMAIL);
    }
}