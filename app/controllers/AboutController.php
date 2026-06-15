<?php
require_once __DIR__ . '/Controller.php';

class AboutController extends Controller {
    public function __construct($pdo) {
        parent::__construct($pdo);
        if (empty($_SESSION['user_id'])) {
            header("Location: /umkm/");
            exit();
        }
    }

    public function index() {
        require_once __DIR__ . '/../views/about.php';
    }
}
?>