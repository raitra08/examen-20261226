<?php

use App\Controllers\AuthController;
use App\Controllers\InterventionController;

// Routes publiques
Flight::route('GET /', [InterventionController::class, 'formulaire']);
Flight::route('POST /intervention', [InterventionController::class, 'ajouter']);
Flight::route('GET /liste/@date', function ($date) {
        $control = new InterventionController();
        $control->liste($date);
        // var_dump($date);
    });
Flight::route('GET /salaire', [InterventionController::class, 'showsalaire']);