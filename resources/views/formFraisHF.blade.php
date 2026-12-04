@extends('layouts.master')

@section('content')
    <form method="POST" action="{{ url('/validerFrais') }}">
        {{ csrf_field() }}

        <input type="hidden" name="id" value="{{ $fraishf->id_frais }}">

        <h1>@if($fraishf->id_frais) Modification @else Ajout @endif d'une note de frai hors forfait</h1>
        <div class="col-md-12 card card-body bg-light">
            <div class="form-group">
                <label class="col-md-3">Date</label>
                <div class="col-md-6">
                    <input type="date" name="date" value={{ DateTimeImmutable::createFromFormat('!d-m-Y', $fraishf->date_fraishorsforfait)?->format('Y-m-d') }} required>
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
                    @if($fraishf->id_frais)
                        <a href="{{ url('/supprimerFrais/' . $fraishf->id_frais) }}" id="suppr" class="btn btn-danger" onclick="return confirm('Êtes vous sur de vouloir supprimer cette fiche de frais ?')">
                            Supprimer
                        </a>
                    @endif
                </div>
            </div>

        </div>
    </form>
@endsection
