<?php
use App\Controllers\AuthController;
use App\Controllers\TourneeController;
use App\Middlewares\AuthMiddleware;

// Publiques
Flight::route('GET /login',   [AuthController::class, 'showLogin']);
Flight::route('POST /login',  [AuthController::class, 'login']);
Flight::route('GET /logout',  [AuthController::class, 'logout']);
Flight::route('GET /form',  [TourneeController::class, 'formulaire']);
Flight::route('POST /',  [TourneeController::class, 'ajouter']);
Flight::route('GET /etudiant/modif/@id:[0-9]+',  [TourneeController::class, 'formModif']);
Flight::route('POST /verification',  [TourneeController::class, 'modifier']);
Flight::route('GET /tournees',  [TourneeController::class, 'afficher']);

// Protégées (connexion requise)
Flight::group('', function () {
    Flight::route('GET /',                      [TourneeController::class, 'index']);
    Flight::route('GET /etudiant/@id:[0-9]+',   [TourneeController::class, 'show']);
}, [new AuthMiddleware()]);

