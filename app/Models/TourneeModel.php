<?php
namespace App\Models;

use PDO;

/** Accès à la table etudiant : tout le SQL est ici. */
class TourneeModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        $requete ="SELECT 
                MOTO.id AS idMoto,
                LIVREUR.nom,
                TOURNEE.dateDebut AS dateDebutTournee,
                TOURNEE.dateFin AS dateFinTournee,
                DISTANCE.kilometresEffectues,
                TOURNEE.recette,
                TOURNEE.carburant
            FROM TOURNEE
            JOIN DISTANCE 
                ON TOURNEE.id_distance = DISTANCE.id
             JOIN AFFECTATION
                ON TOURNEE.id_affectation = AFFECTATION.id
            JOIN MOTO 
                ON AFFECTATION.id_moto = MOTO.id
            JOIN LIVREUR
                ON AFFECTATION.id_livreur = LIVREUR.id";
        return $this->db->query($requete)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM TOURNEE WHERE id_affectation = $id');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }
}
