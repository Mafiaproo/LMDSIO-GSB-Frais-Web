<?php

namespace App\Http\Controllers;

use App\Models\Frais;
use Illuminate\Http\Request;
use App\Services\FraisService;

class FraisController extends Controller
{
    //
    public function listFrais()
    {
        $service = new FraisService();
        $id_visiteur = session('id_visiteur');

        $fiches = $service->getListFrais($id_visiteur);

        return view('listFrais', compact('fiches'));
    }

    public function addFrais()
    {
        return view('formFrais');
    }

    public function validFrais(Request $req)
    {
        $frais = new Frais();
        $service = new FraisService();

        $frais->id_visiteur = session('id_visiteur');

        $date = \DateTime::createFromFormat('Y-m', $req->input('month'));
        $frais->anneemois = $date->format('m-Y');

        $frais->nbjustificatifs = $req->input('nbjustificatifs');
        $frais->montantvalide = $req->input('montantvalid');
        $frais->datemodification = date("Y-m-d");
        $frais->id_etat = $req->input('etat');

        $service->saveFrais($frais);

        return redirect(url('/listerFrais'));
    }
}
