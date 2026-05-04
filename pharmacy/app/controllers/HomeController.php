
<?php
require_once __DIR__ . '/../models/Medicine.php';

class HomeController {

    public function index()
    {
        $medicines = Medicine::featured(8);

        require __DIR__ . '/../views/home/index.php';
    }
}