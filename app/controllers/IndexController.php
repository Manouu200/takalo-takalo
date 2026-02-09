<?php

namespace app\controllers;

use flight\Engine;
use app\models\UserModel;
use app\models\CategorieObjetModel;
use app\models\ObjetModel;
use app\models\UserObjetModel;

class IndexController
{
    protected Engine $app;
    private $userModel;
    private $categorieModel;
    private $objetModel;
    private $userObjetModel;

    public function __construct($app)
    {
        $this->app = $app;
        $db = $this->app->db();

        $this->userModel = new UserModel($db);
        $this->categorieModel = new CategorieObjetModel($db);
        $this->objetModel = new ObjetModel($db);
        $this->userObjetModel = new UserObjetModel($db);
    }

    public function index()
    {
        $users = $this->userModel->getUsers();
        $categories = $this->categorieModel->getCategories();
        $objets = $this->objetModel->getObjets();
        $userobjets = $this->userObjetModel->getUserObjets();

        $this->app->render('index.php', [
            'users' => $users,
            'categories' => $categories,
            'objets' => $objets,
            'userobjets' => $userobjets
        ]);
    }
}
