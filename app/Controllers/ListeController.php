<?php

namespace App\Controllers;

use Flight;
use App\Models\ListeModel;

class ListeController
{
    public function showliste(): void
    {
        $model = new ListeModel(Flight::db());

        Flight::render('liste', ['tableliste' => $model->getListe()]);
    }
}