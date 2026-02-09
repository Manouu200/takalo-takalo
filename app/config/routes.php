<?php

use app\controllers\LivraisonController;
use app\models\LivraisonModel;
use app\controllers\IndexController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

// Création UNIQUE des controllers

$indexController = new IndexController($app);

// Toutes les routes protégées par SecurityHeadersMiddleware
$router->group('', function (Router $router) use ($app, $indexController,) {

    // Page d'accueil (index)
    $router->get('/', function () use ($app, $indexController) {
        $indexController->index();
    });
}, [SecurityHeadersMiddleware::class]);
