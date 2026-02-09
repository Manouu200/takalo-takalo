<?php

namespace app\models;

use Flight;

class UserObjetModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getUserObjets()
    {
        $stmt = $this->db->query("SELECT * FROM user_objet");
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM user_objet WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function assignObjetToUser($id_user, $id_objet)
    {
        $stmt = $this->db->prepare("INSERT INTO user_objet (id_user, id_objet) VALUES (?, ?)");
        return $stmt->execute([$id_user, $id_objet]);
    }
}
