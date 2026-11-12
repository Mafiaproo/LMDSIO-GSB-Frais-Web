@extends('layouts.master')

@section('content')
    <h1 xmlns="http://www.w3.org/1999/html">Liste des fiches de frais</h1>
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">Mois</th>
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
                    <td></td>
                    <td>{{ $frais->nbjustificatifs }}</td>
                    <td>{{ $frais->montantvalide }}</td>
                    <td>{{ $frais->id_etat }}</td>
                    <td></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
