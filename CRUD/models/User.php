<?php
require_once 'config/database.php';

class User {

    public function login($email, $password) {
        global $conn;
        $sql = "SELECT * FROM users WHERE email=? AND password=?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$email, md5($password)]);
        return $stmt->fetch();
    }

    public function create($email, $password) {
        global $conn;
        $sql = "INSERT INTO users (email, password) VALUES (?,?)";
        $stmt = $conn->prepare($sql);
        return $stmt->execute([$email, md5($password)]);
    }

    public function getAll() {
        global $conn;
        return $conn->query("SELECT * FROM users")->fetchAll();
    }

    public function getById($id) {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function update($id, $email) {
        global $conn;
        $stmt = $conn->prepare("UPDATE users SET email=? WHERE id=?");
        return $stmt->execute([$email, $id]);
    }

    public function delete($id) {
        global $conn;
        $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
        return $stmt->execute([$id]);
    }
}
