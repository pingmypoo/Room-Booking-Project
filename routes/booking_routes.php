<?php
require_once __DIR__ . '/../controllers/BookingController.php';

$controller = new BookingController();
$action = $_GET['action'] ?? '';

switch ($action) {

    case 'create':
        $controller->store($_POST);
        break;

    case 'approve':
        $controller->approve($_POST['id']);
        break;

    case 'reject':
        $controller->reject($_POST['id']);
        break;

    case 'cancel':
        $controller->cancel($_POST['id']);
        break;

    case 'list':
        print_r($controller->index());
        break;

    default:
        echo "Invalid action";
}