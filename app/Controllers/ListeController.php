<?php

namespace App\Controllers;

use Flight;
use App\Models\ListeModel;

class ListeController
{
    public function showliste(): void
    {
        $date = '';
        if (isset(Flight::request()->query['date'])) {
            $date = Flight::request()->query['date'];
        }
    
        $model = new ListeModel(Flight::db());
    
        Flight::render('liste', [
            'tableliste' => $model->getListe($date),
            'date'       => $date,
        ]);
    }
}