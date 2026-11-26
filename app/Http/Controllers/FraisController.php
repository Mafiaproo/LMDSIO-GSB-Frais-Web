<?php

namespace App\Http\Controllers;

use App\Models\Etat;
use App\Models\Frais;
use Exception;
use Illuminate\Http\Request;
use App\Services\FraisService;
use Illuminate\Support\Facades\Session;

class FraisController extends Controller
{
    //
    public function listFrais()
    {
        try
        {
            $service = new FraisService();
            $id_visiteur = session('id_visiteur');

            $fiches = $service->getListFrais($id_visiteur);

            return view('listFrais', compact('fiches'));
        }
        catch(Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }

    public function addFrais()
    {
        try
        {
            $frais = new Frais();
            $frais->anneemois = date('m-Y');

            $service = new FraisService();
            $etats = [new Etat()];
            $etats[0]->id_etat = 2;
            $etats[0]->lib_etat = "Création en cours";

            return view('formFrais', compact('frais', 'etats'));
        }
        catch(Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }

    public function validFrais(Request $req)
    {
        try
        {
            $service = new FraisService();

            $id_frais = $req->input('id');

            if ($id_frais) {
                $frais = $service->getFrais($id_frais);
                $frais->id_etat = $req->input('etat');

            } else {
                $frais = new Frais();
                $frais->id_etat = 2;
            }

            $frais->id_visiteur = session('id_visiteur');

            $frais->titre = $req->input('titre');

            $date = \DateTime::createFromFormat('Y-m', $req->input('month'));
            $frais->anneemois = $date->format('m-Y');

            $frais->nbjustificatifs = $req->input('nbjustificatifs');
            $frais->montantvalide = $req->input('montantvalid');
            $frais->datemodification = date("Y-m-d");
            $frais->id_etat = $req->input('etat');

            $service->saveFrais($frais);

            return redirect(url('/listerFrais'));
        }
        catch(Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }

    public function editFrais(string $id)
    {
        try
        {
            $service = new FraisService();
            $frais = $service->getFrais($id);
            $etats = $service->getListEtats();

            return view('formFrais', compact('frais', 'etats'));
        }
        catch(Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }

    public function supprFrais(string $id)
    {
        try {
            $service = new FraisService();

            $service->deleteFrais($id);

            return redirect(url('/listerFrais'));
        }
        catch (Exception $exception)
        {
            if ($exception->getCode() == 23000)
            {
                Session::put('erreur', $exception->getUserMessage());
                return redirect(url('/editerFrais'. $id));
            }
            else
            {
                return view('error', compact('exception'));
            }
        }
    }
}
