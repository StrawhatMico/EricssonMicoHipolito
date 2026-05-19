<?php

namespace App\Controllers;

use Framework\Database;
use Framework\Validation;

class UserController
{
    protected $db;

    public function __construct()
    {
        $config = require basePath('config/db.php');
        $this->db = new Database($config);
    }

    // Show login page
    public function login()
    {
        loadView('users/login');
    }

    // Show register page
    public function create()
    {
        loadView('users/register');
    }

    // Process register
    public function store()
    {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $passwordConfirmation = $_POST['password_confirmation'];

        $errors = [];

        // Validate name
        if (!Validation::string($name, 2, 50)) {
            $errors['name'] = 'Name must be between 2 and 50 characters';
        }

        // Validate email
        if (!Validation::email($email)) {
            $errors['email'] = 'Please enter a valid email address';
        }

        // Check if email already exists
        $params = ['email' => $email];
        $existingUser = $this->db->query('SELECT * FROM users WHERE email = :email', $params)->fetch();
        if ($existingUser) {
            $errors['email'] = 'That email already exists';
        }

        // Validate password
        if (!Validation::string($password, 6, 50)) {
            $errors['password'] = 'Password must be at least 6 characters';
        }

        // Validate password confirmation
        if ($password !== $passwordConfirmation) {
            $errors['password_confirmation'] = 'Passwords do not match';
        }

        if (!empty($errors)) {
            loadView('users/register', [
                'errors' => $errors,
                'user' => [
                    'name' => $name,
                    'email' => $email
                ]
            ]);
        } else {
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $params = [
                'name' => $name,
                'email' => $email,
                'password' => $hashedPassword
            ];

            $this->db->query('INSERT INTO users (name, email, password) VALUES (:name, :email, :password)', $params);

            $userId = $this->db->conn->lastInsertId();

            // Set session
            $_SESSION['user'] = [
                'id' => $userId,
                'name' => $name,
                'email' => $email
            ];

            redirect('/WS03/Public/');
        }
    }

    // Process login
    public function authenticate()
    {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $errors = [];

        // Validate email
        if (!Validation::email($email)) {
            $errors['email'] = 'Please enter a valid email';
        }

        // Validate password
        if (!Validation::string($password, 6, 50)) {
            $errors['password'] = 'Password must be at least 6 characters';
        }

        if (!empty($errors)) {
            loadView('users/login', [
                'errors' => $errors,
                'user' => ['email' => $email]
            ]);
            return;
        }

        // Check credentials
        $params = ['email' => $email];
        $user = $this->db->query('SELECT * FROM users WHERE email = :email', $params)->fetch();

        if (!$user || !password_verify($password, $user->password)) {
            $errors['email'] = 'Invalid credentials';
            loadView('users/login', [
                'errors' => $errors,
                'user' => ['email' => $email]
            ]);
            return;
        }

        // Set session
        $_SESSION['user'] = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email
        ];

        redirect('/WS03/Public/');
    }

    // Logout
    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        redirect('/WS03/Public/auth/login');
    }
}
