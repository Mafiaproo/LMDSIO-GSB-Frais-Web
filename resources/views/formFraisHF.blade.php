@extends('layouts.master')

@section('content')
    <form method="POST" action="{{ route('validerFraisHF') }}">
        {{ csrf_field() }}
        {{ $fraishf->id_frais }}
        <input type="hidden" name="idfrais" value="{{ $fraishf->id_frais }}">

        <input type="hidden" name="id" value="{{ $fraishf->id_fraishorsforfait }}">

        <h1>@if($fraishf->id_fraishorsforfait) Modification @else Ajout @endif d'une note de frai hors forfait</h1>
        <div class="col-md-12 card card-body bg-light">
            <div class="form-group">
                <label class="col-md-3">Date</label>
                <div class="col-md-6">
                    <input type="date" name="date" value='{{ $fraishf->date_fraishorsforfait }}' required>
                </div>
            </div>

            <div class="form-group">
                <label class="col-md-3">Libellé</label>
                <div class="col-md-6">
                    <input type="text" name="libelle" value='{{ $fraishf->lib_fraishorsforfait }}' required>
                </div>
            </div>

            <div class="form-group">
                <label class="col-md-3">Montant</label>
                <div class="col-md-6">
                    <input type="number" step="0.01" name="montant" value="{{ $fraishf->montant_fraishorsforfait }}" required>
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
