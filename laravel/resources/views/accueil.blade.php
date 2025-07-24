@extends('layouts.app')

@section('content')
    <main id="content">
        <!-- ======= Hero Section ======= -->
        <section id="hero" class="hero d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 d-flex flex-column justify-content-center">
                        <h1 data-aos="fade-up">Bienvenue chez Parrainage Enfants</h1>
                        <h2 data-aos="fade-up" data-aos-delay="400">Une organisation dédiée à l'amour et au service des
                            autres.</h2>
                        <div data-aos="fade-up" data-aos-delay="600">
                            <div class="text-center text-lg-start">
                                <a href="{{ route('about') }}"
                                    class="btn-get-started scrollto d-inline-flex align-items-center justify-content-center align-self-center">
                                    <span>En savoir plus</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 hero-img" data-aos="zoom-out" data-aos-delay="200">
                        <img src="{{ asset('assets/img/hero-img.png') }}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </section>
        <!-- End Hero -->
        <!-- ======= Enfants Section ======= -->
        <section id="enfants" class="enfants">
            <div class="container" data-aos="fade-up">
                <div class="section-header">
                    <h2>Nos Enfants</h2>
                    <p>Découvrez les enfants qui ont besoin de votre soutien.</p>
                </div>

                <div class="row gy-4">
                    @forelse($enfants as $enfant)
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="enfant-card">
                                <div class="enfant-img">
                                    @if($enfant->photo)
                                        <img src="{{ asset('storage/enfants_photos/' . $enfant->photo) }}" class="img-fluid"
                                            alt="{{ $enfant->prenom }} {{ $enfant->nom }}">
                                    @else
                                        <img src="{{ asset('assets/img/default-child.png') }}" class="img-fluid"
                                            alt="Photo par défaut">
                                    @endif
                                </div>
                                <div class="enfant-info">
                                    <h3>{{ $enfant->prenom }} {{ $enfant->nom }}</h3>
                                    <ul class="list-unstyled">
                                        <li><strong>Âge :</strong> {{ \Carbon\Carbon::parse($enfant->date_naissance)->age }} ans
                                        </li>
                                        <li><strong>Sexe :</strong> {{ $enfant->sexe }}</li>
                                        <li><strong>Pays :</strong> {{ $enfant->pays }}</li>
                                        <li><strong>Situation :</strong> {{ $enfant->situation ?? 'Non spécifiée' }}</li>
                                        <li>
                                            <strong>Statut :</strong>
                                            <span class="badge {{ $enfant->actif ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $enfant->actif ? 'Actif' : 'Inactif' }}
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center">
                            <p>Aucun enfant disponible pour le moment.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
        <!-- End Enfants Section -->
        <!-- ======= Parrains Section ======= -->
        <section id="parrains" class="parrains">
            <div class="container" data-aos="fade-up">
                <div class="section-header">
                    <h2>Nos Parrains Bienfaiteurs</h2>
                    <p>Découvrez les généreux donateurs qui soutiennent notre cause.</p>
                </div>

                <div class="row gy-4">
                    @forelse($parrains as $parrain)
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="parrain-card">
                                <div class="parrain-img">
                                    @if($parrain->photo)
                                        <img src="{{ asset('storage/parrains/' . $parrain->photo) }}" class="img-fluid"
                                            alt="{{ $parrain->prenom }} {{ $parrain->nom }}">
                                    @else
                                    <img src="{{ asset('assets/img/default.jpg') }}"
                                    class="img-fluid"
                                    style="max-width: 130px; height: auto;"
                                    alt="Photo par défaut">
                                    @endif
                                    <div class="badge bg-primary">
                                        <i class="bi bi-heart-fill"></i> Parrain depuis
                                        {{ $parrain->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                <div class="parrain-info">
                                    <h3>{{ $parrain->prenom }} {{ $parrain->nom }}</h3>
                                    <ul class="list-unstyled">
                                        <li><i class="bi bi-envelope"></i> {{ $parrain->email }}</li>
                                        @if($parrain->telephone)
                                            <li><i class="bi bi-telephone"></i> {{ $parrain->telephone }}</li>
                                        @endif
                                        @if($parrain->adresse)
                                            <li><i class="bi bi-geo-alt"></i> {{ Str::limit($parrain->adresse, 40) }}</li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center">
                            <p>Aucun parrain enregistré pour le moment.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section><!-- End Parrains Section -->
        <!-- ======= Associations Section ======= -->
        <section id="associations" class="associations">
            <div class="container" data-aos="fade-up">
                <div class="section-header">
                    <h2>Nos Associations Partenaires</h2>
                    <p>Découvrez les associations qui œuvrent avec nous.</p>
                </div>

                <div class="row gy-4">
                    @forelse($associations as $association)
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="association-card">
                                <div class="association-img">
                                    @if($association->photo)
                                        <img src="{{ asset('storage/associations/' . $association->photo) }}" class="img-fluid"
                                            alt="{{ $association->nom }}">
                                    @else
                                        <img src="{{ asset('assets/img/default-association.png') }}" class="img-fluid"
                                            alt="Logo par défaut">
                                    @endif
                                </div>
                                <div class="association-info">
                                    <h3>{{ $association->nom }}</h3>
                                    <ul class="list-unstyled">
                                        <li><i class="bi bi-geo-alt"></i> {{ Str::limit($association->adresse, 40) }}</li>
                                        <li><i class="bi bi-telephone"></i> {{ $association->telephone }}</li>
                                        <li><i class="bi bi-envelope"></i> {{ $association->email }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center">
                            <p>Aucune association partenaire pour le moment.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
        <!-- ======= Actualités Section ======= -->
        <section id="actualites" class="actualites">
            <div class="container" data-aos="fade-up">
                <div class="section-header">
                    <h2>Nos Actualités</h2>
                    <p>Découvrez nos dernières actualités et restez informés.</p>
                </div>

                <div class="row gy-4">
                    @forelse($actualites as $actualite)
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="post-box">
                                <div class="post-img">
                                    <img src="{{ asset('storage/image/pub/' . $actualite->image) }}" class="img-fluid" alt="">
                                </div>
                                <div class="post-content">
                                    <h3 class="post-title">{{ $actualite->titre }}</h3>
                                    <p>{{ Str::limit($actualite->description, 100) }}</p>
                                    <a href="{{ route('blogdetail', $actualite->id) }}" class="readmore stretched-link">
                                        <span>Lire plus</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center">
                            <p>Aucune actualité disponible pour le moment.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
        <!-- End Actualités Section -->
    </main>
@endsection
