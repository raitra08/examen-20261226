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
    
    public function getListe()
    {
        $sql = "SELECT a.id_tracteur, 
        t.nom as nom_tracteur,
        a.id_chauffeur, 
        c.nom as nom_chauffeur,
        SUM(p.surface) as hectares_travaillees, 
        SUM(recette) as recetteMontant,
        SUM(gasoil) as gasoilMontant
        FROM affectation a 
        JOIN intervention i ON a.id = i.id_affectation
        JOIN parcelle p ON p.id = i.id_parcelle
        JOIN tracteur t ON t.id = a.id_tracteur
        JOIN chauffeur c ON c.id = a.id_chauffeur 
        GROUP BY i.id_affectation";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

}