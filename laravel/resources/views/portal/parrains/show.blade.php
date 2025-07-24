@extends('../portal.index')

@section('content')
    <main id="content">
        <section id="show-parrain" class="show-parrain">
            <div class="container" data-aos="fade-up">
                <div class="section-header">
                    <h2>Détails du Parrain</h2>
                    <p>Informations détaillées sur le parrain</p>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body">
                                <h3 class="card-title">{{ $parrain->prenom }} {{ $parrain->nom }}</h3>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <strong>Email:</strong> {{ $parrain->email }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Téléphone:</strong> {{ $parrain->telephone ?? 'Non renseigné' }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Adresse:</strong> {{ $parrain->adresse ?? 'Non renseignée' }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Date d'inscription:</strong> {{ $parrain->created_at->format('d/m/Y') }}
                                    </li>
                                </ul>

                                <div class="mt-4">
                                    <a href="{{ route('parrains.edit', $parrain) }}" class="btn btn-warning">
                                        <i class="bi bi-pencil"></i> Modifier
                                    </a>
                                    <a href="{{ route('parrains.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-arrow-left"></i> Retour
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
