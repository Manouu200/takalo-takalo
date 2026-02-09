<?php

namespace app\models;

use Flight;

class ObjetModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getObjets()
    {
        $stmt = $this->db->query("SELECT * FROM objet");
        return $stmt->fetchAll();
    }

    public function getObjetById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM objet WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createObjet($id_categorie, $nom, $image = null, $description = null)
    {
        $stmt = $this->db->prepare("INSERT INTO objet (id_categorie, nom, image, description) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$id_categorie, $nom, $image, $description]);
    }
}
