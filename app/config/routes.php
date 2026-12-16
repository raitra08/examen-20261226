<?php

use App\Controllers\AuthController;
use App\Controllers\InterventionController;
use App\Controllers\SalaireController;

// Routes publiques
Flight::route('GET /', [InterventionController::class, 'formulaire']);
Flight::route('POST /intervention', [InterventionController::class, 'ajouter']);
Flight::route('GET /liste', [InterventionController::class, 'liste']);
Flight::route('GET /salaire', [SalaireController::class, 'showsalaire']);