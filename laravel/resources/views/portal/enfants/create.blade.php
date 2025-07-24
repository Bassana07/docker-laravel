@extends('../portal.index')
@section('content')
    <div class="app-wrapper">
        <div class="app-content pt-3 p-md-3 p-lg-4">
            <div class="container-xl">
                <style>
                    .custom-select {
                        position: relative;
                        display: inline-block;
                    }

                    #searchInput {
                        padding: 5px;
                        border: 1px solid #ccc;
                        border-radius: 4px;
                    }

                    .select-options {
                        position: absolute;
                        background-color: #f9f9f9;
                        border: 1px solid #ccc;
                        border-top: none;
                        display: none;
                        max-height: 200px;
                        overflow-y: auto;
                        z-index: 1;
                        list-style: none;
                        padding: 0;
                        margin: 0;
                    }

                    .option {
                        padding: 10px;
                        cursor: pointer;
                    }

                    .option:hover {
                        background-color: #e9e9e9;
                    }
                </style>
                <h1 class="app-page-title">Ajout d'un enfant</h1>
                <hr class="mb-4">
                <div class="row g-4 settings-section">
                    <div class="col-lg-12 col-md-8">
                        <div class="app-card app-card-settings shadow-sm p-4">
                            <div class="app-card-body">
                                <form class="settings-form" method="post" enctype="multipart/form-data"
                                    action="{{ route('enfants.store') }}">
                                    @csrf
                                    <div class="row">
                                        <div class="mb-3 col-lg-6">
                                            <label for="nom" class="form-label">Nom<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                                id="nom" name="nom" placeholder="Entrez le nom"
                                                value="{{ old('nom') }}">
                                            @error('nom')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-lg-6">
                                            <label for="prenom" class="form-label">Prénom<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('prenom') is-invalid @enderror"
                                                id="prenom" name="prenom" placeholder="Entrez le prénom"
                                                value="{{ old('prenom') }}">
                                            @error('prenom')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="mb-3 col-lg-6">
                                            <label for="date_naissance" class="form-label">Date de naissance<span class="text-danger">*</span></label>
                                            <input type="date" class="form-control @error('date_naissance') is-invalid @enderror"
                                                id="date_naissance" name="date_naissance"
                                                value="{{ old('date_naissance') }}">
                                            @error('date_naissance')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-lg-6">
                                            <label for="sexe" class="form-label">Sexe<span class="text-danger">*</span></label>
                                            <select class="form-control @error('sexe') is-invalid @enderror" id="sexe" name="sexe">
                                                <option value="">Sélectionnez</option>
                                                <option value="Masculin" {{ old('sexe') == 'Masculin' ? 'selected' : '' }}>Masculin</option>
                                                <option value="Féminin" {{ old('sexe') == 'Féminin' ? 'selected' : '' }}>Féminin</option>
                                            </select>
                                            @error('sexe')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="mb-3 col-lg-6">
                                            <label for="pays" class="form-label">Pays<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('pays') is-invalid @enderror"
                                                id="pays" name="pays" placeholder="Entrez le pays"
                                                value="{{ old('pays') }}">
                                            @error('pays')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-lg-6">
                                            <label for="situation" class="form-label">Situation</label>
                                            <input type="text" class="form-control @error('situation') is-invalid @enderror"
                                                id="situation" name="situation" placeholder="Entrez la situation"
                                                value="{{ old('situation') }}">
                                            @error('situation')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="mb-3 col-lg-6">
                                            <label for="photo" class="form-label">Photo</label>
                                            <input type="file" class="form-control @error('photo') is-invalid @enderror"
                                                id="photo" name="photo">
                                            @error('photo')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-lg-6">
                                            <label for="association_id" class="form-label">Association<span class="text-danger">*</span></label>
                                            <select class="form-control @error('association_id') is-invalid @enderror" id="association_id" name="association_id">
                                                <option value="">Sélectionnez une association</option>
                                                @foreach ($associations as $association)
                                                    <option value="{{ $association->id }}" {{ old('association_id') == $association->id ? 'selected' : '' }}>
                                                        {{ $association->nom }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('association_id')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="mb-3 col-lg-12">
                                            <label for="actif" class="form-label">Actif</label>
                                            <div class="form-check">
                                                <input class="form-check-input @error('actif') is-invalid @enderror"
                                                    type="checkbox" id="actif" name="actif"
                                                    value="1" {{ old('actif') ? 'checked' : '' }}>
                                                <label class="form-check-label" for="actif">
                                                    Cochez si l'enfant est actif
                                                </label>
                                            </div>
                                            @error('actif')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <button type="submit" class="btn app-btn-primary">Enregistrer</button>
                                    <a href="{{ route('enfants.index') }}" class="btn btn-danger text-white">Annuler</a>
                                </form>
                            </div><!--//app-card-body-->
                        </div><!--//app-card-->
                    </div>
                </div><!--//row-->
            </div><!--//container-fluid-->
        </div><!--//app-content-->
    </div><!--//app-wrapper-->
@endsection
