<?php

namespace app\models;

use Flight;

class UserModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getUsers()
    {
        $stmt = $this->db->query("SELECT * FROM `user`");
        return $stmt->fetchAll();
    }

    public function getUserById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM `user` WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createUser($username, $email, $password)
    {
        $stmt = $this->db->prepare("INSERT INTO `user` (username, email, password) VALUES (?, ?, ?)");
        return $stmt->execute([$username, $email, $password]);
    }
}
