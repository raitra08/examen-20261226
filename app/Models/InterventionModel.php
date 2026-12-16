<?php

namespace App\Models;

use PDO;

class InterventionModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getTracteurs()
    {
        $sql = "SELECT * FROM TRACTEUR";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getChauffeurs()
    {
        $sql = "SELECT * FROM CHAUFFEUR";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getParcelles()
    {
        $sql = "SELECT * FROM PARCELLE";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajouterIntervention(
        $tracteur,
        $chauffeur,
        $parcelle,
        $dateDebut,
        $dateFin,
        $recette,
        $gasoil
    ) {
        if (strtotime($dateFin) < strtotime($dateDebut)) {
            throw new \Exception("La date de fin doit être après ou égale à la date de début.");
        }

        $date = substr($dateDebut, 0, 10);

        $sql = "SELECT id FROM AFFECTATION
                WHERE id_tracteur = ?
                AND id_chauffeur = ?
                AND dateAffectation = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$tracteur, $chauffeur, $date]);

        $affectation = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$affectation) {
            throw new \Exception("Aucune affectation trouvée pour ce tracteur et ce chauffeur à cette date.");
        }

        $sql = "INSERT INTO INTERVENTION
                (id_affectation, id_parcelle, dateDebut, dateFin, recette, gasoil)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $affectation['id'],
            $parcelle,
            $dateDebut,
            $dateFin,
            $recette,
            $gasoil
        ]);
    }
}