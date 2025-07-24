@extends('layouts.app')

@section('content')
<main id="content">
    <!-- ======= Parrainage Details Section ======= -->
    <section id="parrainage-details" class="parrainage-details">
        <div class="container" data-aos="fade-up">
            <div class="section-header">
                <h2>Détails du Parrainage</h2>
                <p>Informations complètes sur ce lien de parrainage.</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 text-center mb-4">
                                    <div class="enfant-profile">
                                        @if($parrainage->enfant->photo)
                                            <img src="{{ asset('storage/enfants_photos/' . $parrainage->enfant->photo) }}"
                                                 class="img-thumbnail rounded-circle mb-3"
                                                 width="150"
                                                 alt="{{ $parrainage->enfant->prenom }}">
                                        @else
                                            <img src="{{ asset('assets/img/default-child.png') }}"
                                                 class="img-thumbnail rounded-circle mb-3"
                                                 width="150"
                                                 alt="Enfant par défaut">
                                        @endif
                                        <h4>{{ $parrainage->enfant->prenom }} {{ $parrainage->enfant->nom }}</h4>
                                        <p class="text-muted">{{ $parrainage->enfant->age }} ans</p>
                                    </div>
                                </div>

                                <div class="col-md-6 text-center mb-4">
                                    <div class="parrain-profile">
                                        <img src="{{ asset('assets/img/default-user.png') }}"
                                             class="img-thumbnail rounded-circle mb-3"
                                             width="150"
                                             alt="{{ $parrainage->parrain->prenom }}">
                                        <h4>{{ $parrainage->parrain->prenom }} {{ $parrainage->parrain->nom }}</h4>
                                        <p class="text-muted">Parrain/Marraine</p>
                                    </div>
                                </div>
                            </div>

                            <div class="parrainage-info">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <h5><i class="bi bi-calendar"></i> Date de début</h5>
                                            <p>{{ $parrainage->date_debut }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <h5><i class="bi bi-calendar-x"></i> Date de fin</h5>
                                            <p>{{ $parrainage->date_fin ? $parrainage->date_fin : 'Non définie' }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <h5><i class="bi bi-currency-euro"></i> Montant</h5>
                                            <p>{{ $parrainage->montant }}€</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <h5><i class="bi bi-clock-history"></i> Fréquence</h5>
                                            <p>{{ ucfirst($parrainage->frequence) }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <h5><i class="bi bi-info-circle"></i> Statut</h5>
                                            <span class="badge bg-{{ $parrainage->statut == 'actif' ? 'success' : ($parrainage->statut == 'termine' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($parrainage->statut) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <h5><i class="bi bi-calendar-event"></i> Durée</h5>
                                            <p>
                                                @if($parrainage->date_fin)
                                                {{ \Carbon\Carbon::parse($parrainage->date_debut)->diffInMonths(\Carbon\Carbon::parse($parrainage->date_fin)) }} mois
                                                @else
                                                    En cours (depuis {{ $parrainage->date_debut->diffForHumans() }})
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Parrainage Details Section -->
</main>
@endsection
