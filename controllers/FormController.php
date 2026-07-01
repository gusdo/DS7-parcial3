<?php

require_once "../models/Catalogo.php";
require_once "../config/Database.php";

class FormController {

    private $model;

    public function __construct($db) {
        $this->model = new Catalogo($db);
    }

    public function index() {

        $ocupaciones = $this->model->ocupaciones();
        $planillas = $this->model->planillas();
        $rutas = $this->model->rutas();

        include "../views/formulario.php";
    }
}