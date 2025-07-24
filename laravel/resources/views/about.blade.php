@extends('layouts.app')
@section('content')
    <main id="content">
        <!-- ======= About Section ======= -->
        <section id="about" class="about">
            <div class="container" data-aos="fade-up">
                <div class="section-header">
                    <h2>À propos de nous</h2>
                    <p>Découvrez notre mission, notre vision et nos valeurs.</p>
                </div>

                <div class="row g-4 g-lg-5" data-aos="fade-up" data-aos-delay="200">
                    <div class="col-lg-5">
                        <div class="about-img">
                            <img src="{{ asset('assets/img/about.jpg') }}" class="img-fluid" alt="">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <h3 class="pt-0 pt-lg-5">Qui sommes-nous ?</h3>

                    </div>
                </div>
            </div>
        </section>
        <!-- End About Section -->
    </main>
@endsection
