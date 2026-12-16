<?php

namespace App\Controllers;

use Flight;
use App\Models\InterventionModel;

class InterventionController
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

    public function liste($date): void
    {
        $model = new InterventionModel(Flight::db());

        Flight::render('liste', [
            'intervention' => $model->getListe($date),
            'date' => $date
        ]);
    }

    public function showsalaire(): void
    {
        $model = new InterventionModel(Flight::db());

        Flight::render('salaire', ['salaires' => $model->getSalaire()]);
    }

    public function ajouter(): void
    {
        $req = Flight::request()->data;

        $model = new InterventionModel(Flight::db());

        try {
            $model->ajouterIntervention(
                $req->id_tracteur,
                $req->id_chauffeur,
                $req->id_parcelle,
                $req->dateDebut,
                $req->dateFin,
                $req->recette,
                $req->gasoil
            );

            Flight::redirect('/');

        } catch (\Exception $e) {
            Flight::halt(400, $e->getMessage());
        }
    }
}
