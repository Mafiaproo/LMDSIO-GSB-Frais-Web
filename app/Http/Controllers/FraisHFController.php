<?php

namespace App\Http\Controllers;

use App\Models\FraisHF;
use App\Services\FraisService;
use Exception;
use Illuminate\Http\Request;
use App\Services\FraisHFService;

class FraisHFController extends Controller
{

    public function listFraisHF(string $id)
    {
        try {
            $service = new FraisHFService();
            $servicefrais = new FraisService();

            $fraisHF = $service->getListFraisHF($id);
            $fraispage = $servicefrais->getFrais($id);

            $total = $service->getTotalHF($id);

            return view("listFraisHF", compact('fraisHF', 'total', 'fraispage'));
        }
        catch (Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }

    public function addFraisHF(string $id)
    {
        try {
            $service = new FraisHFService();

            $fraishf = new FraisHF();
            $fraishf->id_frais = $id;

            return view('formFraisHF', compact('fraishf'));
        }
        catch (Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }

    public function editFraisHF(string $id)
    {
        try {
            $service = new FraisHFService();

            $fraishf = $service->getFraisHF($id);

            return view('formFraisHF', compact('fraishf'));
        }
        catch (Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }

    public function validateFraisHF(Request $req)
    {
        try {
            $service = new FraisHFService();
            $id_fraishf = $req->input('id');
            $idfrais = $req->input('idfrais');


            if($id_fraishf)
            {
                $fraishf = $service->getFraisHF($id_fraishf);
            }
            else
            {
                $fraishf = new FraisHF();
            }

            $fraishf->id_frais = $idfrais;

            $fraishf->date_fraishorsforfait = $req->input('date');

            $fraishf->lib_fraishorsforfait = $req->input('libelle');

            $service->saveFraisHF($fraishf);

            return redirect(route('listFraisHF', $fraishf->id_frais));
        }
        catch (Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }
}
