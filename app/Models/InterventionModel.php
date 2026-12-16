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
    
    public function getListe()
    {
        $sql = "SELECT * FROM INTERVENTION ORDER BY DATE(dateDebut)";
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

}
