@extends('portal.index')
@section('content')
    <div class="app-wrapper">
        <div class="app-content pt-3 p-md-3 p-lg-4">
            <div class="container-xl">
                <div class="row g-3 mb-4 align-items-center justify-content-between">
                    <div class="col-auto">
                        <h1 class="app-page-title mb-0">Fiche de l'enfant</h1>
                    </div>
                    <div class="col-auto">
                        <div class="page-utilities">
                            <div class="row g-2 justify-content-start justify-content-md-end align-items-center">
                                <div class="col-auto">
                                    <a class="btn btn-danger text-white" href="{{ route('enfants.index') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                            class="bi bi-arrow-bar-left" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd"
                                                d="M12.5 15a.5.5 0 0 1-.5-.5v-13a.5.5 0 0 1 1 0v13a.5.5 0 0 1-.5.5M10 8a.5.5 0 0 1-.5.5H3.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L3.707 7.5H9.5a.5.5 0 0 1 .5.5" />
                                        </svg>
                                        Retour
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-content" id="orders-table-tab-content">
                    <div class="tab-pane fade show active" id="orders-all" role="tabpanel" aria-labelledby="orders-all-tab">
                        <div class="app-card app-card-orders-table shadow-sm mb-5">
                            <div class="app-card-body">
                                <div class="table-responsive">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-lg-4 p-2">
                                                @if($enfant->photo)
                                                    <img class="rounded" style="width:100%"
                                                        src="{{ asset('storage/enfants_photos/' . basename($enfant->photo)) }}" />
                                                @else
                                                    <div class="text-center py-5 bg-light rounded">
                                                        <i class="fas fa-child fa-3x text-muted"></i>
                                                        <p class="mt-2">Aucune photo disponible</p>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="col-lg-8">
                                                <h2 class="mt-2">{{ $enfant->prenom }} {{ $enfant->nom }}</h2>
                                                <hr>
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <p><strong>Date de naissance :</strong>
                                                            {{ \Carbon\Carbon::parse($enfant->date_naissance)->format('d/m/Y') }}
                                                        </p>
                                                        <p><strong>Âge :</strong>
                                                            {{ \Carbon\Carbon::parse($enfant->date_naissance)->age }} ans
                                                        </p>
                                                        <p><strong>Sexe :</strong> {{ $enfant->sexe }}</p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p><strong>Pays :</strong> {{ $enfant->pays }}</p>
                                                        <p><strong>Situation :</strong>
                                                            {{ $enfant->situation ?? 'Non spécifiée' }}</p>
                                                        <p><strong>Statut :</strong>
                                                            <span
                                                                class="badge {{ $enfant->actif ? 'bg-success' : 'bg-secondary' }}">
                                                                {{ $enfant->actif ? 'Actif' : 'Inactif' }}
                                                            </span>
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <strong>Association :</strong>
                                                    <p>{{ $enfant->association->nom ?? 'Non affilié' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
