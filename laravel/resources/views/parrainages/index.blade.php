@extends('layouts.app')

@section('content')
<main id="content">
    <!-- ======= Parrainages Section ======= -->
    <section id="parrainages" class="parrainages">
        <div class="container" data-aos="fade-up">
            <div class="section-header">
                <h2>Nos Parrainages</h2>
                <p>Découvrez les liens de parrainage qui font la différence.</p>
            </div>

            <div class="mb-4 text-end">
                <a href="{{ route('parrainages.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i>Parrainer un Enfant
                </a>
            </div>

            <div class="row gy-4">
                @forelse($parrainages as $parrainage)
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="parrainage-card">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <div class="parrainage-img">
                                        @if($parrainage->enfant->photo)
                                            <img src="{{ asset('storage/enfants_photos/' . $parrainage->enfant->photo) }}"
                                                 class="img-fluid rounded-start"
                                                 alt="{{ $parrainage->enfant->prenom }}">
                                        @else
                                            <img src="{{ asset('assets/img/default-child.png') }}"
                                                 class="img-fluid rounded-start"
                                                 alt="Enfant par défaut">
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="parrainage-info bg-white p-3 border rounded">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h4 class="mb-0">{{ $parrainage->enfant->prenom }} {{ $parrainage->enfant->nom }}</h4>
                                            <span class="badge bg-{{ $parrainage->statut == 'actif' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($parrainage->statut) }}
                                            </span>
                                        </div>

                                        <p class="text-muted mb-3">Parrainé par Mm/Mr{{ $parrainage->parrain->civilite }} {{ $parrainage->parrain->prenom }} {{ $parrainage->parrain->nom }}</p>

                                        <ul class="list-unstyled mb-3">
                                            <li class="mb-1">
                                                <i class="bi bi-calendar me-2"></i>
                                                <strong>Début:</strong> {{ \Carbon\Carbon::parse($parrainage->date_debut)->format('d/m/Y') }}
                                            </li>
                                            @if($parrainage->date_fin)
                                                <li class="mb-1">
                                                    <i class="bi bi-calendar-x me-2"></i>
                                                    <strong>Fin:</strong> {{ \Carbon\Carbon::parse($parrainage->date_fin)->format('d/m/Y') }}
                                                </li>
                                            @endif
                                            <li class="mb-1">
                                                <i class="bi bi-currency-euro me-2"></i>
                                                <strong>Montant:</strong> {{ number_format($parrainage->montant, 2, ',', ' ') }}€ ({{ $parrainage->frequence }})
                                            </li>
                                        </ul>

                                        <div class="d-flex justify-content-end">
                                            <a href="{{ route('parrainages.show', $parrainage->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye me-1"></i> Détails
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="alert alert-info">
                            Aucun parrainage enregistré pour le moment.
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $parrainages->links() }}
            </div>
        </div>
    </section>
    <!-- End Parrainages Section -->
</main>
@endsection
