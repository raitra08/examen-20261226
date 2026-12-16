<?php
namespace App\Controllers;

use App\Models\TourneeModel;
use Flight;

class TourneeController
{
    public function index(): void
    {
        $model = new TourneeModel(Flight::db());
        Flight::render('liste', ['etudiants' => $model->findAll()]);
    }

    // Flight transmet les paramètres d'URL sous forme de chaîne
    public function show(string $id): void
    {
        $model = new TourneeModel(Flight::db());
        $etudiant = $model->find((int) $id);
        if ($etudiant === null) {
            Flight::notFound();
            return;
        }
        Flight::render('fiche', ['e' => $etudiant]);
    }

    public function formulaire(): void{
        Flight::render('form');
    }

    public function ajouter(): void
    {
        $req = Flight::request()->data;
    
        $nom = $req->nom;
        $prenom = $req->prenom;
        $email = $req->email;
        $promo = $req->promo;
    
        $nouveau = Flight::db()->prepare('INSERT INTO etudiant (nom, prenom, email, promo) VALUES (?,?,?,?)');
        $nouveau->execute([$nom, $prenom, $email, $promo]);
        Flight::redirect('/');
    }

    public function formModif($id): void{
        Flight::render('modif', ['id' => $id]);
    }
    

    public function modifier(): void
    {
        $req = Flight::request()->data;

        $id = $req->id;
        $nom = $req->nom;
        $prenom = $req->prenom;
        $email = $req->email;
        $promo = $req->promo;

        $nouveau = Flight::db()->prepare('UPDATE etudiant SET nom=?,prenom=?,email=?,promo=? WHERE id=?');
        $nouveau->execute([$nom, $prenom, $email, $promo, $id]);
        Flight::redirect('../');
    }

    
}
