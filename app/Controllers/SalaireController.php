<?php

namespace App\Controllers;

use Flight;
use App\Models\InterventionModel;

class SalaireController
{
    public function formulaire(): void
    {
        $model = new InterventionModel(Flight::db());

        Flight::render('form', [
            'tracteurs' => $model->getTracteurs(),
            'chauffeurs' => $model->getChauffeurs(),
            'parcelles' => $model->getParcelles()
        ]);
    }

    public function showsalaire(): void
    {
        $model = new InterventionModel(Flight::db());

        Flight::render('salaire', ['salaires' => $model->getSalaire()]);
    }
}
