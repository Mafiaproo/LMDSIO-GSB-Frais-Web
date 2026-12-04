@extends('layouts.master')

@section('content')
    <form method="POST" action="{{ url('/validerFrais') }}">
        {{ csrf_field() }}

        <input type="hidden" name="id" value="{{ $frais->id_frais }}">

        <h1>@if($frais->id_frais) Modification @else Ajout @endif d'une note de frais</h1>
        <div class="col-md-12 card card-body bg-light">
            <div class="form-group">
                <label class="col-md-3">Mois</label>
                <div class="col-md-6">
                    <input type="month" name="month" value={{ DateTimeImmutable::createFromFormat('!m-Y', $frais->anneemois)?->format('Y-m') }} required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Titre</label>
                <div class="col-md-6">
                    <input type="text" name="titre" required maxlength="50" value={{ $frais->titre }} >
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Montant saisi</label>
                <div class="col-md-6">
                    <input type="number" readonly>
                </div>
                <br/>
                <div class="col-md-12 col-md-offset-3">
                    <a class="btn btn-info" @if(!$frais->id_frais) disabled @else href="{{ url('/listerFraisHF/' . $frais->id_frais) }}" @endif">Frais hors forfait</a>
                    <a class="btn btn-info" @if(!$frais->id_frais) disabled @endif">Frais au forfait</a>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Nombre Justificatifs</label>
                <div class="col-md-6">
                    <input type="number" name="nbjustificatifs" value={{ $frais->nbjustificatifs }} required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Montant Valider</label>
                <div class="col-md-6">
                    <input type="number" name="montantvalid" value={{ $frais->montantvalide }} required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Etat</label>
                <div class="col-md-6">
                    <select name="etat" id="etat" required>
                        @foreach($etats as $etat)
                            <option @if($frais->id_etat == $etat->id_etat) selected @endif value={{ $etat->id_etat }}>{{ $etat->lib_etat }}</option>
                        @endforeach
                    </select>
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
                    @if($frais->id_frais)
                        <a href="{{ url('/supprimerFrais/' . $frais->id_frais) }}" id="suppr" class="btn btn-danger" onclick="return confirm('Êtes vous sur de vouloir supprimer cette fiche de frais ?')">
                            Supprimer
                        </a>
                    @endif
                </div>
            </div>

        </div>
    </form>
@endsection
