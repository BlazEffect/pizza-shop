<?php

require_once '../autoload.php';

use Controllers\AuthController;

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

$auth = new AuthController();

switch ($action) {
    case 'login':
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $response = $auth->login($email, $password);
        break;

    case 'register':
        $data = [
            'name'        => trim($_POST['name'] ?? ''),
            'lastName'    => trim($_POST['lastName'] ?? ''),
            'middleName'  => !empty($_POST['middleName']) ? trim($_POST['middleName']) : null,
            'phoneNumber' => trim($_POST['phoneNumber'] ?? ''),
            'email'       => trim($_POST['email'] ?? ''),
            'password'    => $_POST['password'] ?? ''
        ];
        $response = $auth->register($data);
        break;

    case 'check':
        if (isset($_SESSION['user_id'])) {
            $response = [
                'status' => 'logged_in',
                'user_name' => $_SESSION['user_name'],
                'user_lastName' => $_SESSION['user_lastName']
            ];
        } else {
            $response = ['status' => 'guest'];
        }
        break;

    default:
        $response = ['status' => 'error', 'message' => 'Неизвестное действие'];
}

echo json_encode($response);
?>