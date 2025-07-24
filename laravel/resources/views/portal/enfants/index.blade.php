@extends('portal.index')
@section('content')
    <div class="app-wrapper">

        <div class="app-content pt-3 p-md-3 p-lg-4">
            <div class="container-xl">

                <div class="row g-3 mb-4 align-items-center justify-content-between">
                    <div class="col-auto">
                        <h1 class="app-page-title mb-0">Liste des enfants</h1>
                    </div>
                    <div class="col-auto">
                        <div class="page-utilities">
                            <div class="row g-2 justify-content-start justify-content-md-end align-items-center">
                                <div class="col-auto">
                                    <form class="table-search-form row gx-1 align-items-center">
                                        <div class="col-auto">
                                            <input type="text" id="search-global" name="searchorders"
                                                class="form-control search-orders"
                                                placeholder="Effectuer une recherche ici">
                                        </div>
                                    </form>
                                </div><!--//col-->
                                <div class="col-auto">
                                    <a href="{{ route('enfants.create') }}" class="btn app-btn-primary">
                                        <i class="fas fa-plus"></i> Ajouter
                                    </a>
                                </div>
                            </div><!--//row-->
                        </div><!--//table-utilities-->
                    </div><!--//col-auto-->
                </div><!--//row-->
                <div class="tab-content" id="orders-table-tab-content">
                    <div class="tab-pane fade show active" id="orders-all" role="tabpanel" aria-labelledby="orders-all-tab">
                        <div class="app-card app-card-orders-table shadow-sm mb-5">
                            <div class="app-card-body">
                                <div class="table-responsive">
                                    <table class="table app-table-hover mb-0 text-left">
                                        <thead>
                                            <tr>
                                                <th class="cell">#</th>
                                                <th class="cell">Photo</th>
                                                <th class="cell">Nom</th>
                                                <th class="cell">Prénom</th>
                                                <th class="cell">Date Naissance</th>
                                                <th class="cell">Sexe</th>
                                                <th class="cell">Association</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($enfants as $key => $enfant)
                                                <tr>
                                                    <td class="cell">{{ $key + 1 }}</td>
                                                    <td class="cell">
                                                        @if($enfant->photo)
                                                            <img class="rounded" style="width:25%"
                                                                src="{{ asset('storage/enfants_photos/' . basename($enfant->photo)) }}" />
                                                        @else
                                                            <span class="text-muted">Aucune photo</span>
                                                        @endif
                                                    </td>
                                                    <td class="cell"><span class="truncate">{{ $enfant->nom }}</span></td>
                                                    <td class="cell"><span class="truncate">{{ $enfant->prenom }}</span></td>
                                                    <td class="cell">{{ $enfant->date_naissance}}</td>
                                                    <td class="cell">{{ $enfant->sexe }}</td>
                                                    <td class="cell">{{ $enfant->association->nom ?? '-' }}</td>
                                                    <th class="cell">
                                                        <div class="container">
                                                            <div class="row">
                                                                <div class="col-4">
                                                                    <a href="{{ route('enfants.show', $enfant->id) }}">
                                                                        <i class="fas fa-eye text-primary"></i> </a>
                                                                </div>
                                                                <div class="col-4">
                                                                    <a href="{{ route('enfants.edit', $enfant->id) }}">
                                                                        <i class="fas fa-edit text-secondary"></i> </a>
                                                                </div>
                                                                <div class="col-4">
                                                                    <form action="{{ route('enfants.destroy', $enfant->id) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <a href="{{ route('enfants.destroy', $enfant->id) }}"
                                                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                                                            <i class="fas fa-trash text-danger"></i>
                                                                        </a>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </th>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td class="cell" colspan="8">Aucun enfant enregistré</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div><!--//table-responsive-->
                            </div><!--//app-card-body-->
                        </div><!--//app-card-->
                        <nav class="app-pagination">
                            <ul class="pagination justify-content-center">
                                {{ $enfants->links() }}
                            </ul>
                        </nav><!--//app-pagination-->
                    </div><!--//tab-pane-->
                </div><!--//tab-content-->
            </div><!--//container-fluid-->
        </div><!--//app-content-->
    </div><!--//app-wrapper-->
@endsection
