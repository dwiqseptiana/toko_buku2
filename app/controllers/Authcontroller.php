<?php
require_once "../app/models/User.php";

class Authcontroller
{
    private $userModel;

    public function __construct()
    {
        $db = new Database();
        $this->userModel = new User($db->conn);
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $user = $this->userModel->findByUsername($username);
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user;
                header("Location: index.php?controller=buku&action=index");
                exit;
            } else {
                $error = "Login gagal!";
            }
        }
        include "../app/views/auth/login.php";
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role     = $_POST['role'] ?? 'member';

            $this->userModel->create($username, $password, $role);
            header("Location: index.php?controller=auth&action=login");
            exit;
        }
        include "../app/views/auth/register.php";
    }

    public function logout()
    {
        session_destroy();
        header("Location: index.php?controller=auth&action=login");
    }
}
