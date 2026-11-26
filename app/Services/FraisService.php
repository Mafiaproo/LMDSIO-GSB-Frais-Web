<?php

namespace App\Services;

use App\Exceptions\UserException;
use App\Models\Etat;
use App\Models\Frais;
use Illuminate\Database\QueryException;

class FraisService
{
    public function getListFrais($id_visiteur)
    {
        try
        {
            $liste = Frais::query()
                ->select('frais.*', 'etat.lib_etat')
                ->join('etat', 'etat.id_etat', '=', 'frais.id_etat')
                ->where('id_visiteur', '=', $id_visiteur)
                ->get();
            return $liste;
        }
        catch (QueryException $exception)
        {
            $userMessage = "Erreur d'acces à la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function saveFrais(Frais $frais)
    {
        try
        {
            $frais->save();
        }
        catch (QueryException $exception)
        {
            $userMessage = "Erreur de sauvegarde à la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function getFrais(string $id)
    {
        try
        {
            $frais = Frais::query()->find($id);
            return $frais;
        }
        catch (QueryException $exception)
        {
            $userMessage = "Erreur de récupération de la note de frais";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function getListEtats()
    {
        try
        {
            $etats = Etat::query()->get();
            return $etats;
        }
        catch (QueryException $exception)
        {
            $usermsg = 'Une erreur est survenue lors de la récuperation des etats.';
            throw new UserException($usermsg, $exception->getMessage(), $exception->getCode());
        }
    }

    public function deleteFrais(string $id)
    {
        try {
            $frais = Frais::query()->find($id);

            $frais->delete();
        }
        catch (QueryException $exception)
        {
            $usermsg = "Une erreur est survenue lors de la suppression de la fiche de frais.";
            throw new UserException($usermsg, $exception->getMessage(), $exception->getCode());
        }
    }
}
