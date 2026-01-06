<?php
require_once 'controllers/AuthController.php';

$action = $_GET['action'] ?? '';
$page   = $_GET['page'] ?? '';

$controller = new AuthController();

if ($action === 'login') {
    $controller->login();
}
elseif ($page === 'dashboard') {
    require 'views/dashboard.php';
}
elseif ($page === 'users') {
    $controller->listUsers();
}
elseif ($page === 'addUser') {
    $controller->addUser();
}
elseif ($page === 'editUser') {
    $controller->editUser();
}
elseif ($page === 'deleteUser') {
    $controller->deleteUser();
}
else {
    require 'views/login.php';
}

