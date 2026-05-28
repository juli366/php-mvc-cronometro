<?php
require_once __DIR__ . '/../models/CronometroModel.php';

class CronometroController {
    private CronometroModel $model;

    public function __construct() {
        $this->model = new CronometroModel();
    }

    public function index(): void {
        $pageTitle    = 'Cronómetro Online';
        $pageSubtitle = 'Mide tiempos con precisión de centésimas';

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/cronometro/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }
}
