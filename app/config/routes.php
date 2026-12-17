<?php

use App\Controllers\AuthController;
use App\Controllers\InterventionController;
use App\Controllers\ListeController;
use App\Controllers\SalaireController;

// Routes publiques
Flight::route('GET /', [InterventionController::class, 'formulaire']);
Flight::route('POST /intervention', [InterventionController::class, 'ajouterIntervention']);
Flight::route('GET /liste', [ListeController::class, 'showliste']);
Flight::route('GET /salaire', [SalaireController::class, 'showsalaire']);
Flight::route('POST /salaire', [SalaireController::class, 'modifierTaux']);
