@extends('layouts.app')

@section('content')
    <main id="content">
        <!-- ======= Breadcrumbs ======= -->
        <div class="breadcrumbs d-flex align-items-center" style="
                          background-image: url('{{ asset('assets/img/accueil/image1.jpg') }}');
                        ">
            <div class="container position-relative d-flex flex-column align-items-center" data-aos="fade">
                <h2>Details Actualités</h2>
                <ol>
                    <li><a href="{{ route('accueil') }}">Accueil</a></li>
                    <li>Details Actualités</li>
                </ol>
            </div>
        </div>
        <!-- End Breadcrumbs -->
        <!-- ======= Recent Blog Posts Section ======= -->
        <section id="blog" class="blog">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row g-5">
                    <div class="col-lg-10 mx-auto">
                        <article class="blog-details">
                            <div class="post-img">
                                <img src="{{ asset('storage/image/pub/' . $details->image) }}" alt="Image de l'actualité"
                                    class="img-fluid" />
                            </div>

                            <h2 class="title">
                                {{ $details->titre }}
                            </h2>
                            <hr>
                            <div class="meta-top">
                                <ul>
                                    <li class="d-flex align-items-center">
                                        <i class="bi bi-person"></i>
                                        <a href="#">{{ $details->auteur ?? 'Redacteur' }}</a>
                                    </li>
                                    <li class="d-flex align-items-center">
                                        <i class="bi bi-clock"></i>
                                        <a href="#"><time datetime="2020-01-01">{{ $details->created_at }}</time></a>
                                    </li>
                                    <li class="d-flex align-items-center">
                                        <i class="bi bi-chat-dots"></i>
                                        <a href="#">
                                            {{ $nombreCommentaires > 1 ? $nombreCommentaires . ' commentaires' : $nombreCommentaires . ' commentaire' }}</a>
                                    </li>
                                </ul>
                            </div>
                            <hr>
                            <!-- End meta top -->

                            <div class="content">
                                <p>
                                    {{ $details->description }}
                                </p>
                            </div>
                        </article>

                        <div class="comments">
                            <div class="reply-form">
                                <h4>Ajouter un commentaire</h4>
                                <p>
                                    Votre adresse électronique ne sera pas
                                    publiée. Les champs obligatoires sont
                                    marqués *
                                </p>
                                @if(session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif
                                <form action="{{ route('commentaires.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id_actualite" value="{{ $details->id }}">
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <input name="nom" type="text" class="form-control"
                                                placeholder="Votre Nom complet*" required />
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <input name="email" type="email" class="form-control"
                                                placeholder="Votre Email" />
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col form-group">
                                            <textarea name="commentaire" class="form-control"
                                                placeholder="Exprimez vous-ici *" required></textarea>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        Publier
                                    </button>
                                </form>
                            </div>
                            <h4 class="comments-count mt-4">
                                {{ $nombreCommentaires > 1 ? $nombreCommentaires . ' commentaires' : $nombreCommentaires . ' commentaire' }}
                            </h4>
                            <div id="comment-1" class="comment">
                                <div class="d-flex">
                                    <div class="comment-img">
                                        <img src="assets/img/blog/comments-1.jpg" alt="" />
                                    </div>
                                    <div>
                                        @foreach ($commentairePosts as $key => $value)
                                            <h5>
                                                <a href="#">{{ $value->nom }}</a>
                                                {{-- <a href="#" class="reply"><i class="bi bi-reply-fill"></i>
                                                    Reply</a> --}}
                                            </h5>
                                            <time datetime="2020-01-01">{{ $value->created_at }}</time>
                                            <p>
                                                {{ $value->commentaire }}
                                            </p>
                                            <hr>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Blog Details Section -->

        <!-- End Recent Blog Posts Section -->
    </main>
@endsection
