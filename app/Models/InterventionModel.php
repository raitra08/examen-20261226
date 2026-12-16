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
    
    public function getListe($date)
    {
        $sql = "SELECT * FROM INTERVENTION WHERE DATE(dateDebut)='$date'";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSalaire()
    {
        $sql = "SELECT
        a.id_chauffeur,
        c.nom,
        a.dateAffectation AS jour,
        SUM(i.recette) AS versementTotal,

        CASE
            WHEN SUM(i.recette) >= p.versementMinimum
            THEN p.tauxSuperieur
            ELSE p.tauxInferieur
        END AS taux,

        SUM(i.recette) *
        CASE
            WHEN SUM(i.recette) >= p.versementMinimum
            THEN p.tauxSuperieur
            ELSE p.tauxInferieur
        END / 100 AS salaire

        FROM affectation a
        JOIN intervention i ON a.id = i.id_affectation
        JOIN chauffeur c ON c.id = a.id_chauffeur
        JOIN parametre_salaire p
        ON a.id_tracteur = p.id_tracteur
        AND a.dateAffectation >= p.dateDebut
        AND (
            p.dateFin IS NULL
            OR a.dateAffectation <= p.dateFin
        )
        GROUP BY a.id_chauffeur, c.nom, a.dateAffectation, p.versementMinimum, p.tauxInferieur, p.tauxSuperieur";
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