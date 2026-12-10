<?php

namespace App\Services;

use App\Exceptions\UserException;
use App\Models\FraisHF;
use Illuminate\Database\QueryException;

class FraisHFService
{

    public function getListFraisHF(string $id)
    {
        try {
            $fraislist = FraisHF::query()->where('id_frais', $id)->orderBy('date_fraishorsforfait')->get();

            return $fraislist;
        }
        catch (QueryException $exception)
        {
            $umessage = "Une erreur est survenue lors de la récupération des frais hors forfait, veuillez réessayer ulterieurement.";
            throw new UserException($umessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function getTotalHF(string $id)
    {
        try {
            $totalHF = FraisHF::query()->where('id_frais', '=', $id)->sum('montant_fraishorsforfait');

            return $totalHF;
        }
        catch (QueryException $exception)
        {
            $usermessage = "Une erreur est survenue lors de la récupération du montant total hors forfait du frais";
            throw new UserException($usermessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function getFraisHF(string $id)
    {
        try {
            $fraisHF = FraisHF::query()->find($id);

            return $fraisHF;
        }
        catch (QueryException $exception)
        {
            $usermessage = "Une erreur est survenue lors de la récupération du frais hors forfait";
            throw new UserException($usermessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function saveFraisHF(FraisHF $fraishf)
    {
        try
        {
            $fraishf->save();
        }
        catch (QueryException $exception)
        {
            $userMessage = "Erreur de sauvegarde à la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }
}
