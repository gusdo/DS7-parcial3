<?php

class Database {

    public function connect() {
        try {
            return new PDO(
                "mysql:host=127.0.0.1;dbname=parcial3;charset=utf8mb4",
                "root",
                ""
            );
        } catch (PDOException $e) {
            die("Error conexión: " . $e->getMessage());
        }
    }
}