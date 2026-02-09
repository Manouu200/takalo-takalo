<?php
use app\controllers\LivraisonController;
use app\models\LivraisonModel;

// Création UNIQUE du model et controller
$model = new LivraisonModel(Flight::db());
$controller = new LivraisonController($model);

// ===============================
// Liste des livraisons
// ===============================
$router->get('/', function() use ($controller) {
    $livraisons = $controller->index();
    Flight::render('livraison/index.php', compact('livraisons'));
});

// ===============================
// Formulaire ajout
// ===============================
$router->get('/livraison/create', function() use ($controller) {
    $data = $controller->create();
    Flight::render('livraison/create.php', $data);
});

// ===============================
// Traitement ajout
// ===============================
$router->post('/livraison/store', function() use ($controller) {
    $controller->store($_POST); // ✅ on passe les données
    Flight::redirect('/');
});


// ===============================
// Formulaire modification
// ===============================
$router->get('/livraison/edit/@id', function($id) use ($controller) {
    $data = $controller->edit($id);
    if (!$data) Flight::halt(404, 'Livraison introuvable');
    Flight::render('livraison/edit.php', $data);
});

// ===============================
// Traitement modification
// ===============================
$router->post('/livraison/update/@id', function($id) use ($controller) {
    $controller->update($id, $_POST);
    Flight::redirect('/');
});

// ===============================
// Bénéfices par période
// ===============================
$router->get('/benefices/@type', function ($type) use ($controller) {

    $benefices = $controller->benefices($type);

    Flight::render('livraison/benefices.php', [
        'benefices' => $benefices,
        'type' => $type
    ]);
});
