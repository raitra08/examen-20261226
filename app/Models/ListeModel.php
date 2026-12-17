<?php

namespace App\Models;

use PDO;

class ListeModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }
    
    // public function getListe()
    // {
    //     $sql = "SELECT a.id_tracteur, 
    //     t.nom as nom_tracteur,
    //     a.id_chauffeur, 
    //     c.nom as nom_chauffeur,
    //     SUM(p.surface) as hectares_travaillees, 
    //     SUM(recette) as recetteMontant,
    //     SUM(gasoil) as gasoilMontant
    //     FROM affectation a 
    //     JOIN intervention i ON a.id = i.id_affectation
    //     JOIN parcelle p ON p.id = i.id_parcelle
    //     JOIN tracteur t ON t.id = a.id_tracteur
    //     JOIN chauffeur c ON c.id = a.id_chauffeur 
    //     GROUP BY i.id_affectation";
    //     return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    // }

    public function getListe($date = null)
    {
        $sql = "SELECT a.dateAffectation AS jour,
                a.id_tracteur,
                t.nom AS nom_tracteur,
                a.id_chauffeur,
                c.nom AS nom_chauffeur,
                SUM(p.surface)  AS hectares_travaillees,
                SUM(i.recette)  AS recetteMontant,
                SUM(i.gasoil)   AS gasoilMontant
            FROM affectation a
            JOIN intervention i ON a.id = i.id_affectation
            JOIN parcelle p     ON p.id = i.id_parcelle
            JOIN tracteur t     ON t.id = a.id_tracteur
            JOIN chauffeur c    ON c.id = a.id_chauffeur";
    
        $params = [];
        if ($date != '') {
            $sql .= " WHERE a.dateAffectation = ?";
            $params[] = $date;
        }
    
        $sql .= " GROUP BY a.dateAffectation, a.id
                  ORDER BY a.dateAffectation, a.id_tracteur";
    
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}