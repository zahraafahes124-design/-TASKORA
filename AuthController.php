<?php

require_once __DIR__ . "/../models/User.php";

class AuthController
{
    private $user;

    public function __construct($pdo)
    {
        $this->user = new User($pdo);
    }

    public function register($data)
    {
        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        if ($name === '' || $email === '' || $password === '') {
            return "All fields are required.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Please enter a valid email.";
        }

        if (strlen($password) < 8) {
            return "Password must be at least 8 characters.";
        }

        try {
            $this->user->register($name, $email, $password);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return "This email is already registered.";
            }

            return "Registration failed. Please try again.";
        }
    }

    public function login($data)
    {
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        if ($email === '' || $password === '') {
            return "Email and password are required.";
        }

        $user = $this->user->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            return "Invalid email or password.";
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        return true;
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
    }
}