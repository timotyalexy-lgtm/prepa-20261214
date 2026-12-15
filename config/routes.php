<?php
require_once __DIR__ . '/../controllers/TourneeController.php';

Flight::set('flight.views.path', __DIR__ . '/../views');

Flight::route('GET /', function () {
    Flight::redirect('/tournees/nouvelle');
});

// Partie 3 : saisie des tournées
Flight::route('GET /tournees/nouvelle', ['TourneeController', 'formulaire']);
Flight::route('POST /tournees', ['TourneeController', 'enregistrer']);