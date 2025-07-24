@extends('../portal.index')
@section('content')
    <div class="app-wrapper">
        <div class="app-content pt-3 p-md-3 p-lg-4">
            <div class="container-xl">
                <h1 class="app-page-title">Modification d'une association</h1>
                <hr class="mb-4">
                <div class="row g-4 settings-section">
                    <div class="col-lg-12 col-md-8">
                        <div class="app-card app-card-settings shadow-sm p-4">
                            <div class="app-card-body">
                                <form class="settings-form" method="post" enctype="multipart/form-data"
                                    action="{{ route('associations.update', $association->id) }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="mb-3 col-lg-6">
                                            <label for="nom" class="form-label">Nom<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                                id="nom" name="nom" placeholder="Entrez le nom"
                                                value="{{ old('nom', $association->nom) }}">
                                            @error('nom')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-lg-6">
                                            <label for="email" class="form-label">Email<span class="text-danger">*</span></label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                                id="email" name="email" placeholder="Entrez l'email"
                                                value="{{ old('email', $association->email) }}">
                                            @error('email')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="mb-3 col-lg-6">
                                            <label for="telephone" class="form-label">Téléphone<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('telephone') is-invalid @enderror"
                                                id="telephone" name="telephone" placeholder="Entrez le téléphone"
                                                value="{{ old('telephone', $association->telephone) }}">
                                            @error('telephone')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-lg-6">
                                            <label for="photo" class="form-label">Photo</label>
                                            <input type="file" class="form-control @error('photo') is-invalid @enderror"
                                                id="photo" name="photo">
                                            @if($association->photo)
                                                <div class="mt-2">
                                                    <img src="{{ asset('storage/associations/' . $association->photo) }}"
                                                         alt="Photo actuelle" width="100">
                                                </div>
                                            @endif
                                            @error('photo')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="adresse" class="form-label">Adresse<span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('adresse') is-invalid @enderror"
                                            id="adresse" name="adresse" rows="2">{{ old('adresse', $association->adresse) }}</textarea>
                                        @error('adresse')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror"
                                            id="description" name="description" rows="3">{{ old('description', $association->description) }}</textarea>
                                        @error('description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn app-btn-primary">Mettre à jour</button>
                                    <a href="{{ route('associations.index') }}" class="btn btn-danger text-white">Annuler</a>
                                </form>
                            </div><!--//app-card-body-->
                        </div><!--//app-card-->
                    </div>
                </div><!--//row-->
            </div><!--//container-fluid-->
        </div><!--//app-content-->
    </div><!--//app-wrapper-->
@endsection
