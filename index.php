<?php

require_once "controllers/TaskController.php";

$page = $_GET['page'] ?? 'dashboard';

$controller = new TaskController();

switch ($page) {

    case 'tasks':
        $controller->index();
        break;

    case 'createTask':
        $controller->create();
        break;

    case 'storeTask':
        $controller->store();
        break;

    case 'editTask':
        $controller->edit();
        break;

    case 'updateTask':
        $controller->update();
        break;

    case 'deleteTask':
        $controller->delete();
        break;

    default:
        require "views/dashboard.php";
}
