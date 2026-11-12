@extends('layouts.master')

@section('content')
    <form method="POST" action="{{ url('/validerFrais') }}">
        {{ csrf_field() }}

        <h1>Ajout d'une note de frais</h1>
        <div class="col-md-12 card card-body bg-light">
            <div class="form-group">
                <label class="col-md-3">Mois</label>
                <div class="col-md-6">
                    <input type="month" name="month" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Montant saisi</label>
                <div class="col-md-6">
                    <input type="number" readonly>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Nombre Justificatifs</label>
                <div class="col-md-6">
                    <input type="number" name="nbjustificatifs" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Montant Valider</label>
                <div class="col-md-6">
                    <input type="number" name="montantvalid" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Etat</label>
                <div class="col-md-6">
                    <input type="number" name="etat" required>
                </div>
            </div>

            <hr>

            <div class="form-group">
                <div class="col-md-12 col-md-offset-3">
                    <button type="submit" class="btn btn-primary">
                        Valider
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="if (confirm('Annuler la saisie ?')) window.location='{{ url('/') }}">
                        Annuler
                    </button>
                </div>
            </div>

        </div>
    </form>
@endsection
