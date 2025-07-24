@extends('layouts.app')

@section('content')
<main id="content">
    <!-- ======= Create Parrainage Section ======= -->
    <section id="create-parrainage" class="create-parrainage">
        <div class="container" data-aos="fade-up">
            <div class="section-header">
                <h2>Nouveau Parrainage</h2>
                <p>Créez un nouveau lien de parrainage.</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <form action="{{ route('parrainages.store') }}" method="POST">
                                @csrf

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="enfant_id" class="form-label">Enfant</label>
                                        <select class="form-select @error('enfant_id') is-invalid @enderror"
                                                id="enfant_id" name="enfant_id" required>
                                            <option value="">Sélectionnez un enfant</option>
                                            @foreach($enfants as $enfant)
                                                <option value="{{ $enfant->id }}" {{ old('enfant_id') == $enfant->id ? 'selected' : '' }}>
                                                    {{ $enfant->prenom }} {{ $enfant->nom }} ({{ $enfant->age }} ans)
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('enfant_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="parrain_id" class="form-label">Parrain/Marraine</label>
                                        <select class="form-select @error('parrain_id') is-invalid @enderror"
                                                id="parrain_id" name="parrain_id" required>
                                            <option value="">Sélectionnez un parrain</option>
                                            @foreach($parrains as $parrain)
                                                <option value="{{ $parrain->id }}" {{ old('parrain_id') == $parrain->id ? 'selected' : '' }}>
                                                    {{ $parrain->prenom }} {{ $parrain->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('parrain_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="date_debut" class="form-label">Date de début</label>
                                        <input type="date" class="form-control @error('date_debut') is-invalid @enderror"
                                               id="date_debut" name="date_debut" value="{{ old('date_debut') }}" required>
                                        @error('date_debut')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="date_fin" class="form-label">Date de fin (optionnel)</label>
                                        <input type="date" class="form-control @error('date_fin') is-invalid @enderror"
                                               id="date_fin" name="date_fin" value="{{ old('date_fin') }}">
                                        @error('date_fin')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="frequence" class="form-label">Fréquence</label>
                                        <select class="form-select @error('frequence') is-invalid @enderror"
                                                id="frequence" name="frequence" required>
                                            <option value="">Sélectionnez une fréquence</option>
                                            <option value="mensuel" {{ old('frequence') == 'mensuel' ? 'selected' : '' }}>Mensuel</option>
                                            <option value="trimestriel" {{ old('frequence') == 'trimestriel' ? 'selected' : '' }}>Trimestriel</option>
                                            <option value="annuel" {{ old('frequence') == 'annuel' ? 'selected' : '' }}>Annuel</option>
                                            <option value="ponctuel" {{ old('frequence') == 'ponctuel' ? 'selected' : '' }}>Ponctuel</option>
                                        </select>
                                        @error('frequence')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="montant" class="form-label">Montant (€)</label>
                                        <input type="number" step="0.01" class="form-control @error('montant') is-invalid @enderror"
                                               id="montant" name="montant" value="{{ old('montant') }}" required>
                                        @error('montant')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="statut" class="form-label">Statut</label>
                                    <select class="form-select @error('statut') is-invalid @enderror"
                                            id="statut" name="statut" required>
                                        <option value="actif" {{ old('statut') == 'actif' ? 'selected' : '' }}>Actif</option>
                                        <option value="inactif" {{ old('statut') == 'inactif' ? 'selected' : '' }}>Inactif</option>
                                        <option value="suspendu" {{ old('statut') == 'suspendu' ? 'selected' : '' }}>Suspendu</option>
                                        <option value="termine" {{ old('statut') == 'termine' ? 'selected' : '' }}>Terminé</option>
                                    </select>
                                    @error('statut')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="{{ route('parrainages.index') }}" class="btn btn-secondary me-md-2">
                                        <i class="bi bi-arrow-left"></i> Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save"></i> Enregistrer
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Create Parrainage Section -->
</main>
@endsection
