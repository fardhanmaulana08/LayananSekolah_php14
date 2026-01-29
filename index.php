<?php
session_start();

define('BASE_PATH', __DIR__);
define('BASE_URL', '/Gen_4/sistem_layanan_sekolah');

require BASE_PATH . '/config/database.php';
require BASE_PATH . '/helpers/auth.php';

$page   = $_GET['page']   ?? 'layanan';
$action = $_GET['action'] ?? 'index';

switch ($page) {
    case 'layanan':
        require BASE_PATH . '/layanan/controllers/LayananController.php';
        $controller = new LayananController();
        break;
    
    case 'users':
        require BASE_PATH . '/users/controllers/UserController.php';
        $controller = new UserController();
        break;
        
    default:
        require BASE_PATH . '/layanan/controllers/LayananController.php';
        $controller = new LayananController();
        break;
}

if (!method_exists($controller, $action)) {
    die('Action tidak ditemukan');
}

$controller->$action();
