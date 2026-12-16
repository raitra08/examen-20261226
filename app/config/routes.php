<?php

use App\Controllers\AuthController;
use App\Controllers\InterventionController;

// Routes publiques
Flight::route('GET /', [InterventionController::class, 'formulaire']);
Flight::route('POST /intervention', [InterventionController::class, 'ajouter']);
Flight::route('GET /liste/@date', [InterventionController::class, 'liste']);
Flight::route('GET /salaire', [InterventionController::class, 'showsalaire']);