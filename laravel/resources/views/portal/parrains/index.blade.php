@extends('layouts.app')

@section('content')
<main id="content">
    <!-- ======= Parrains Section ======= -->
    <section id="parrains" class="parrains">
        <div class="container" data-aos="fade-up">
            <div class="section-header">
                <h2>Nos Parrains</h2>
                <p>Découvrez les généreux donateurs qui soutiennent notre cause.</p>
            </div>

            <div class="mb-4 text-end">
                <a href="{{ route('parrains.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Inscription Parrain
                </a>
            </div>

            <div class="row gy-4">
                @forelse($parrains as $parrain)
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="parrain-card">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <div class="parrain-img">
                                        <img src="{{ asset('assets/img/default-parrain.png') }}"
                                             class="img-fluid rounded-start"
                                             alt="{{ $parrain->prenom }}">
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="parrain-info">
                                        <h3>{{ $parrain->prenom }} {{ $parrain->nom }}</h3>
                                        <ul class="list-unstyled">
                                            <li><i class="bi bi-envelope"></i> {{ $parrain->email }}</li>
                                            @if($parrain->telephone)
                                                <li><i class="bi bi-telephone"></i> {{ $parrain->telephone }}</li>
                                            @endif
                                            @if($parrain->adresse)
                                                <li><i class="bi bi-geo-alt"></i> {{ Str::limit($parrain->adresse, 30) }}</li>
                                            @endif
                                            <li>
                                                <i class="bi bi-calendar"></i>
                                                Membre depuis {{ $parrain->created_at->diffForHumans() }}
                                            </li>
                                        </ul>
                                        {{-- <div class="d-flex justify-content-between">
                                            <a href="{{ route('parrains.show', $parrain->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i> Profil
                                            </a>
                                            <a href="{{ route('parrains.edit', $parrain->id) }}" class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-pencil"></i> Modifier
                                            </a>
                                            <form action="{{ route('parrains.destroy', $parrain->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce parrain ?')">
                                                    <i class="bi bi-trash"></i> Supprimer
                                                </button>
                                            </form>
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="alert alert-info">
                            Aucun parrain enregistré pour le moment.
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $parrains->links() }}
            </div>
        </div>
    </section>
    <!-- End Parrains Section -->
</main>
@endsection
