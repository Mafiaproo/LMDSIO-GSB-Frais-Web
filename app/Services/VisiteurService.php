<?php

namespace App\Services;

use App\Exceptions\UserException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;
use App\Models\Visiteur;

class VisiteurService
{


    public function signIn(mixed $login, mixed $pwd)
    {
        try
        {
            $visiteur = Visiteur::query()->where('login_visiteur', '=', $login)->first();

            if ($visiteur && $visiteur->pwd_visiteur == $pwd) {
                Session::put('id_visiteur', $visiteur->id_visiteur);
                Session::put('visiteur', "$visiteur->prenom_visiteur $visiteur->nom_visiteur");
                return true;
            }
            return false;
        }
        catch (QueryException $exception)
        {
            $userMessage = "Erreur lors de la connection au service.";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function signOut(): void
    {
        try
        {
            Session::remove('id_visiteur');
        }
        catch (\Exception $exception)
        {
            $userMessage = "Erreur lors de la déconnection.";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }
}
