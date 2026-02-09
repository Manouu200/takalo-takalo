<?php

namespace app\models;

use Flight;

class CategorieObjetModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getCategories()
    {
        $stmt = $this->db->query("SELECT * FROM categorie_objet");
        return $stmt->fetchAll();
    }

    public function getCategorieById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM categorie_objet WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createCategorie($nom)
    {
        $stmt = $this->db->prepare("INSERT INTO categorie_objet (nom) VALUES (?)");
        return $stmt->execute([$nom]);
    }
}
