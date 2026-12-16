<?php

use App\Controllers\AuthController;
use App\Controllers\InterventionController;

// Routes publiques
Flight::route('GET /login', [AuthController::class, 'showLogin']);
Flight::route('POST /login', [AuthController::class, 'login']);
Flight::route('GET /logout', [AuthController::class, 'logout']);

Flight::route('GET /', [InterventionController::class, 'formulaire']);
Flight::route('GET /form', [InterventionController::class, 'formulaire']);
Flight::route('POST /intervention', [InterventionController::class, 'ajouter']);
Flight::route('GET /liste', [InterventionController::class, 'liste']);
