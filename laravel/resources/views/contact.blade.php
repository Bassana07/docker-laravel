@extends('layouts.app')

@section('content')
    <main id="content">
        <!-- ======= Contact Section ======= -->
        <section id="contact" class="contact">
            <div class="container" data-aos="fade-up">
                <div class="section-header">
                    <h2>Contactez-nous</h2>
                    <p>Nous serions ravis de répondre à vos questions.</p>
                </div>
                <div class="row gx-lg-0 gy-4">
                    <div class="col-lg-12">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        <form action="{{ route('contact.store') }}" method="POST" class="php-email-form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <input type="text" name="nom" class="form-control" placeholder="Votre nom" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <input type="email" name="email" class="form-control" placeholder="Votre email"
                                        required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <input type="text" name="sujet" class="form-control" placeholder="Sujet" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <input type="number" name="telephone" class="form-control" placeholder="Telephone"
                                        required>
                                </div>
                            </div>
                            <div class="form-group mt-3">
                                <textarea name="description" class="form-control" rows="5" placeholder="Message"
                                    required></textarea>
                            </div>
                            <div class="text-center mt-3">
                                <button type="submit">Envoyer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Contact Section -->
    </main>
@endsection
