<?php

namespace App\Controllers;

class HomeController extends Controller
{

    public function index()
    {
        // NB : la ligne "$creation = new Creation();" du projet original a été
        // retirée : elle instanciati la classe Creation sans l'importer
        // (pas de "use App\Entities\Creation;") et la variable n'était utilisée
        // nulle part, ce qui provoquait une erreur fatale sur la page d'accueil.
        $this->render('home/index');
    }
}
