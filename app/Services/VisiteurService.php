<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;
use App\Models\Visiteur;

class VisiteurService
{


    public function signIn(mixed $login, mixed $pwd)
    {
        $visiteur = Visiteur::query()->where('login_visiteur', '=', $login)->first();

        if($visiteur && $visiteur->pwd_visiteur == $pwd)
        {
            Session::put('id_visiteur', $visiteur->id_visiteur);
            Session::put('visiteur', "$visiteur->prenom_visiteur $visiteur->nom_visiteur");
            return true;
        }
        return false;
    }

    public function signOut(): void
    {
        Session::remove('id_visiteur');
    }
}
