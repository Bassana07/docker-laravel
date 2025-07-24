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
                <h1 class="app-page-title">Edition d'une actualité</h1>
                <hr class="mb-4">
                <div class="row g-4 settings-section">
                    <div class="col-lg-12 col-md-8">
                        <div class="app-card app-card-settings shadow-sm p-4">
                            <div class="app-card-body">
                                <form class="settings-form" method="post" enctype="multipart/form-data"
                                    action="{{ route('actualite.update', $actualite->id) }}">
                                    @csrf
                                    @method('put')
                                    <div class="row">
                                        <div class="mb-3 col-lg-12">
                                            <label for="setting-input-1" class="form-label">Titre<span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('titre') is-invalid @enderror"
                                                id="setting-input-1" name="titre" placeholder="Entrez le titre"
                                                @error('titre')
                                                 is-invalid
                                                @enderror
                                                value="{{ old('titre', $actualite->titre) }}">
                                            @error('titre')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="mb-3 col-lg-6">
                                            <label for="setting-input-1" class="form-label">Image<span
                                                    class="text-danger">*</span></label>
                                            <input type="file"
                                                class="form-control @error('image')
                                                 is-invalid
                                                @enderror"
                                                id="setting-input-1" name="image" placeholder="Entrez l'image"
                                                value="{{ old('image') }}">
                                            @error('image')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-lg-6">
                                            <label for="setting-input-1" class="form-label">Auteur</label>
                                            <input type="text"
                                                class="form-control @error('auteur')
                                                 is-invalid
                                                @enderror"
                                                id="setting-input-1" name="auteur"
                                                value="{{ old('auteur', $actualite->auteur) }}">
                                            @error('auteur')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="mb-3 col-lg-12 select-btn ">
                                            <label for="setting-input-1" class="form-label">Desciption<span
                                                    class="text-danger">*</span></label><br>
                                            <textarea
                                                class="form-control @error('description')
                                                 is-invalid
                                                @enderror"
                                                name="description" placeholder="Entrez la description ici" cols="30">{{ $actualite->description }}</textarea>
                                            @error('description')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <button type="submit" class="btn app-btn-primary">Enregistrer</button>
                                    <a href="{{ route('actualite.index') }}" class="btn btn-danger text-white">Annuler</a>
                                </form>
                            </div><!--//app-card-body-->
                        </div><!--//app-card-->
                    </div>
                </div><!--//row-->
            </div><!--//container-fluid-->
        </div><!--//app-content-->
    </div><!--//app-wrapper-->
@endsection
