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

    public function liste(): void
    {
        $model = new InterventionModel(Flight::db());

        Flight::render('liste', ['intervention' => $model->getListe()]);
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
    }

    public function ajouterIntervention(): void
    {
        $req = Flight::request()->data;

        $tracteur = $req->id_tracteur;
        $chauffeur = $req->id_chauffeur;
        $parcelle = $req->id_parcelle;
        $dateDebut = $req->dateDebut;
        $dateFin = $req->dateFin;
        $recette = $req->recette;
        $gasoil = $req->gasoil;

        if ($dateFin < $dateDebut) {
            throw new \Exception("Date invalide");
        }

        $date = substr($dateDebut, 0, 10);

        $stmt = Flight::db()->prepare(
            "SELECT id FROM AFFECTATION
            WHERE id_tracteur = ?
            AND id_chauffeur = ?
            AND dateAffectation = ?"
        );

        $stmt->execute([$tracteur, $chauffeur, $date]);

        $affectation = $stmt->fetch();

        if ($affectation) {
            $idAffectation = $affectation['id'];
        }
        else {
            // si le chauffeur est déjà affecté à un autre tracteur
            $stat = Flight::db()->prepare(
                "SELECT id FROM AFFECTATION
                WHERE id_chauffeur = ?
                AND dateAffectation = ?
                AND id_tracteur = ?"
            );

            $stat->execute([$chauffeur, $date, $tracteur]);

            $verifAff = $stat->fetch();

            if ($verifAff) {
                throw new \Exception("efa affecté à un autre tracteur io chauffeur io amin'io date io");
            }

            $nouveau = Flight::db()->prepare("INSERT INTO AFFECTATION (id_tracteur, id_chauffeur, dateAffectation)VALUES (?, ?, ?)");

            $nouveau->execute([
                $tracteur,
                $chauffeur,
                $date
            ]);

            $res = Flight::db()->prepare(
                "SELECT id FROM AFFECTATION
                WHERE id_tracteur = ?
                AND id_chauffeur = ?
                AND dateAffectation = ?"
            );

            $res->execute([$tracteur, $chauffeur, $date]);

            $valiny = $res->fetch();

            $idAffectation = $valiny['id'];
        }


        $intervention = Flight::db()->prepare(
            "INSERT INTO INTERVENTION
            (id_affectation, id_parcelle, dateDebut, dateFin, recette, gasoil)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $intervention->execute([
            $idAffectation,
            $parcelle,
            $dateDebut,
            $dateFin,
            $recette,
            $gasoil
        ]);

        Flight::redirect('/');
    }
}
