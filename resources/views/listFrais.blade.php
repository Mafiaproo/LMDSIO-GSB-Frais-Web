@extends('layouts.master')

@section('content')
    <h1 xmlns="http://www.w3.org/1999/html">Liste des fiches de frais</h1>
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">Mois</th>
                <th scope="col">Titre</th>
                <th scope="col">Date Modification</th>
                <th scope="col">Montant saisi</th>
                <th scope="col">Nb justificatifs</th>
                <th scope="col">Montant validé</th>
                <th scope="col">Etat</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($fiches as $frais)
                <tr>
                    <td>{{ $frais->anneemois }}</td>
                    <td>{{ $frais->titre }}</td>
                    <td>{{ $frais->datemodification }}</td>
                    <td></td>
                    <td>{{ $frais->nbjustificatifs }}</td>
                    <td>{{ $frais->montantvalide }}</td>
                    <td>{{ $frais->lib_etat }}</td>
                    <td><a href="{{ url('/editerFrais/' . $frais->id_frais) }}">Edite</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
