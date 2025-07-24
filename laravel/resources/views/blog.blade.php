@extends('layouts.app')

@section('content')
    <main id="content">
        <!-- ======= Breadcrumbs ======= -->
        <div class="breadcrumbs d-flex align-items-center" style="background-image: url('assets/img/accueil/image1.jpg')">
            <div class="container position-relative d-flex flex-column align-items-center" data-aos="fade">
                <h2>Actualités</h2>
                <ol>
                    <li><a href="{{ route('accueil') }}">Accueil</a></li>
                    <li>Actualités</li>
                </ol>
            </div>
        </div>
        <!-- End Breadcrumbs -->

        <!-- ======= Recent Blog Posts Section ======= -->
        <section id="recent-blog-posts" class="recent-blog-posts">
            <div class="container" data-aos="fade-up">
                <div class="section-header">
                    <h2>Actualités</h2>
                    <p>
                        Découvrez nos dernières actualités et restez à jour sur nos
                        projets et initiatives !
                    </p>
                </div>

                <div class="row gy-5">
                    @forelse($actualites as $key => $value)
                        <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="post-item position-relative h-100">

                                <div class="post-img position-relative overflow-hidden">
                                    <img src="{{ asset('storage/image/pub/' . $value->image) }}" class="img-fluid" alt="">
                                    <span class="post-date">{{ $value->created_at }}</span>
                                </div>

                                <div class="post-content d-flex flex-column">

                                    <h3 class="post-title">{{ $value->titre }}</h3>

                                    <div class="meta d-flex align-items-center">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-person"></i> <span
                                                class="ps-2">{{ $value->auteur ?? 'Rédacteur' }}</span>
                                        </div>
                                    </div>
                                    <hr>
                                    <a href="{{ route('blogdetail', $value->id) }}" class="readmore stretched-link"><span>Lire
                                            plus</span><i class="bi bi-arrow-right"></i></a>
                                </div>

                            </div>
                        </div><!-- End post item -->
                    @empty
                        <div class="text-center">
                            <img src="{{ asset('assets/img/nodata.svg') }}" alt="Illustration de donnée vide" class="img-fluid"
                                style="max-width: 150px;"> <!-- Ajuste la taille de l'image -->
                            <p class="mt-3">Il n'y a pas d'actualités pour le moment.</p>
                        </div>
                    @endforelse
                </div>
                <div class="blog-pagination justify-content-center my-5">
                    {{ $actualites->links('pagination::bootstrap-5') }}
                </div><!-- End blog pagination -->
            </div>

        </section>
        <!-- End Recent Blog Posts Section -->
    </main>
@endsection
