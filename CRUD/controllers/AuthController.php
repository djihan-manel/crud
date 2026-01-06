<?php
require_once 'models/User.php';

class AuthController {

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = new User();
            $result = $user->login($_POST['email'], $_POST['password']);

            if ($result) {
                session_start();
                $_SESSION['user'] = $result['email'];
                header("Location: index.php?page=dashboard");
            } else {
                $error = "Email أو كلمة السر خاطئة";
                require 'views/login.php';
            }
        }
    }

    public function listUsers() {
        $user = new User();
        $users = $user->getAll();
        require 'views/users.php';
    }

    public function addUser() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = new User();
            $user->create($_POST['email'], $_POST['password']);
            header("Location: index.php?page=users");
        }
        require 'views/addUser.php';
    }

    public function editUser() {
        $user = new User();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user->update($_POST['id'], $_POST['email']);
            header("Location: index.php?page=users");
        }

        $data = $user->getById($_GET['id']);
        require 'views/editUser.php';
    }

    public function deleteUser() {
        $user = new User();
        $user->delete($_GET['id']);
        header("Location: index.php?page=users");
    }
}
