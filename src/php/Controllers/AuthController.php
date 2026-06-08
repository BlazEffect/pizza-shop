<?php

namespace Controllers;

use models\User;

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function login($email, $password) {
        if (empty($email) || empty($password)) {
            return ['status' => 'error', 'message' => 'Заполните все поля'];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['status' => 'error', 'message' => 'Неверный формат email'];
        }

        $user = $this->userModel->findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            return ['status' => 'error', 'message' => 'Неверный email или пароль'];
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_lastName'] = $user['lastName'];
        $_SESSION['user_email'] = $user['email'];

        return [
            'status' => 'success',
            'message' => 'Добро пожаловать!',
            'user_name' => $user['name'],
            'user_lastName' => $user['lastName']
        ];
    }

    public function register($data) {
        $required = ['name', 'lastName', 'phoneNumber', 'email', 'password'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return ['status' => 'error', 'message' => "Поле '{$field}' обязательно"];
            }
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return ['status' => 'error', 'message' => 'Неверный формат email'];
        }

        if (!preg_match('/^[\+0-9\s\-\(\)]+$/', $data['phoneNumber'])) {
            return ['status' => 'error', 'message' => 'Некорректный номер телефона'];
        }

        if (strlen($data['password']) < 6) {
            return ['status' => 'error', 'message' => 'Пароль должен быть не менее 6 символов'];
        }

        if ($this->userModel->emailExists($data['email'])) {
            return ['status' => 'error', 'message' => 'Email уже зарегистрирован'];
        }

        $created = $this->userModel->create($data);
        if ($created) {
            return ['status' => 'success', 'message' => 'Регистрация успешна! Теперь войдите.'];
        } else {
            return ['status' => 'error', 'message' => 'Ошибка при создании аккаунта'];
        }
    }
}
?>