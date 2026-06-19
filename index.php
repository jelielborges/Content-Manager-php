<?php
if (!isset($_SESSION)) session_start();

require_once 'src/Controllers/AuthController.php';
require_once 'src/Controllers/TaskController.php';

$action = $_GET['action'] ?? 'dashboard';

$authController = new AuthController();
$taskController = new TaskController();

switch ($action) {
    case 'register':
        $authController->register();
        break;
    case 'login':
        $authController->login();
        break;
    case 'logout':
        $authController->logout();
        break;
    case 'dashboard':
        $taskController->dashboard();
        break;
    case 'create_task':
        $taskController->create();
        break;
    case 'edit_task':
        $taskController->edit();
        break;
    case 'delete_task':
        $taskController->delete();
        break;
    default:
        $taskController->dashboard();
        break;
}