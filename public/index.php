<?php
session_start();
require_once "../config/database.php";

// Load controller otomatis
$controller = $_GET['controller'] ?? 'auth';
$action     = $_GET['action'] ?? 'login';

$controllerName = ucfirst($controller) . "Controller";
$controllerFile = "../app/controllers/" . $controllerName . ".php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $ctrl = new $controllerName();
    if (method_exists($ctrl, $action)) {
        $ctrl->$action();
    } else {
        echo "Action tidak ditemukan.";
    }
} else {
    echo "Controller tidak ditemukan.";
}
