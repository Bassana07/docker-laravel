<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Filles du de Marie</title>
    <meta name="description"
        content="Soleil Resources International, Leader burkinabe dans l&#039;industrie miniere, specialise dans l&#039;exploitation de gisements auriferes. Decouvrez nos projets phares, dont la relance de la mine de Youga, et notre engagement pour le developpement economique du Burkina Faso.">
    <meta name="keywords"
        content="Soleil Resources, Soleil Mining, Burkina Mining Company, BMC SA, Ouaré Mining Company, OMC SA, Netiana Mining Company, NMC SA, CImmetalgroup, Inoussa KANAZOE, Poco TAPSOBA, Mine de Youga, exploitation minière, Burkina Faso, mines d'or, secteur minier">
    <meta name="csrf-token" content="4qlRUKMNJQZ6CQj1SskpwP5Q9aidVJITqapx5LL4">
    <!-- Favicons -->
    <link href="{{asset('assets/img/favicon.png')}}" rel="icon">
    <link href="{{asset('assets/img/apple-touch-icon.pngs')}}" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,600;1,700&family=Roboto:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Work+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet">
    <!-- Vendor CSS Files -->
    <link href="{{asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
    <link href="{{asset('assets/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet">
    <link href="{{asset('assets/vendor/aos/aos.css')}}" rel="stylesheet">
    <link href="{{asset('assets/vendor/glightbox/css/glightbox.min.css')}}" rel="stylesheet">
    <link href="{{asset('assets/vendor/swiper/swiper-bundle.min.css')}}" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="{{asset('assets/css/main.css')}}" rel="stylesheet">
</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="header d-flex align-items-center" style="background-color:hsla(0, 4%, 10%, 0.53)">
        <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

            <a href="{{route('accueil')}}" class="logo d-flex align-items-center">
                <img src="/assets/img/logo-SR1.png" alt="Logo">
            </a>

            <i class="mobile-nav-toggle mobile-nav-show bi bi-list"></i>
            <i class="mobile-nav-toggle mobile-nav-hide d-none bi bi-x"></i>
            <nav id="navbar" class="navbar">
                <ul>
                    <li><a href="{{route('accueil')}}" class="active">Accueil</a></li>
                    <li><a href="{{route('about')}}">Qui sommes-nous ?</a></li>
                    <li class="dropdown"><a href="#"><span>Notre Vie Religieuse</span> <i
                                class="bi bi-chevron-down dropdown-indicator"></i></a>
                        <ul>
                            <li><a href="#">Origine FCM</a></li>
                            <li><a href="#">Notre Charisme</a></li>
                            <li><a href="#">Notre Vie Spirituelle</a></li>
                            <li><a href="#">Notre Vie Fraternelle</a></li>
                            <li><a href="#">Reseau Scolaire</a></li>
                        </ul>
                    </li>
                    <li><a href="#">Identite</a></li>
                    <li><a href="#">Mission</a></li>
                    <li><a href="#">Actualités </a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </nav><!-- .navbar -->

        </div>
    </header><!-- End Header -->
    <!-- ======= Hero Section ======= -->
    <style>
        @media (max-width: 767.98px) {
            .contact .info-item p {
                text-align: center;
            }
        }
    </style>
    <section id="hero" class="hero">
        <div class="info d-flex align-items-center">
            <div class="container mt-5">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h2 data-aos="fade-down">PARRAINAGES ENFANTS-BURKINA FASO avec

                            <span>blablbabla</span><br>
                        </h2>
                        <a data-aos="fade-up" data-aos-delay="200" href="{{route('about')}}" class="btn-get-started">Qui
                            sommes-nous ?</a>
                    </div>
                </div>
            </div>
        </div>

        <div id="hero-carousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">

            <div class="carousel-item active" style="background-image: url(assets/img/accueil/image1.jpg)"></div>
            <div class="carousel-item active" style="background-image: url(assets/img/accueil/image5.jpg)"></div>
            <div class="carousel-item active" style="background-image: url(assets/img/accueil/image3.jpg)"></div>
            <div class="carousel-item active" style="background-image: url(assets/img/accueil/image5.jpg)"></div>

            <a class="carousel-control-prev" href="#hero-carousel" role="button" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
            </a>

            <a class="carousel-control-next" href="#hero-carousel" role="button" data-bs-slide="next">
                <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
            </a>

        </div>

    </section>

    <main id="main">
        @yield('main')
    </main>

    <!-- ======= Footer ======= -->
    <footer id="footer" class="footer">

        <div class="footer-content position-relative">
            <div class="container">
                <div class="row">

                    <div class="col-lg-4 col-md-6">
                        <div class="footer-info">
                            <img src="/assets/img/logo-SR.png" alt="Logo soleil Resources" width="40%" class="mb-3">
                            <p>
                                Suite 310, Barkly Wharf,
                                Le Caudan Waterfront,<br>
                                Port Louis, Ile Maurice <br><br>

                                <strong>Email:</strong> infos@parrainages.com<br>
                            </p>
                            <div class="social-links d-flex mt-3">
                                <a href="#" class="d-flex align-items-center justify-content-center"><i
                                        class="bi bi-twitter"></i></a>
                                <a href="#" class="d-flex align-items-center justify-content-center"><i
                                        class="bi bi-facebook"></i></a>
                                <a href="#" class="d-flex align-items-center justify-content-center"><i
                                        class="bi bi-instagram"></i></a>
                                <a href="#" class="d-flex align-items-center justify-content-center"><i
                                        class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                    </div><!-- End footer info column-->

                    <div class="col-lg-2 col-md-3 footer-links">
                        <h4>Liens utiles</h4>
                        <ul>
                            <li><a href="{{route('accueil')}}">Accueil</a></li>
                            <li><a href="{{route('about')}}">Qui sommes-nous ?</a></li>
                            <li><a href="#">Actualités</a></li>
                            <li><a href="#">Mission</a></li>
                            <li><a href="{{route('contact')}}">Contact</a></li>
                        </ul>
                    </div><!-- End footer links column-->

                    <div class="col-lg-2 col-md-3 footer-links">
                        <h4>Autres Pages</h4>
                        <ul>
                            <li><a href="#">Historique</a></li>
                            <li><a href="#">Vie spirituelle</a></li>
                            <li><a href="#">Vie fraternelle</a></li>
                            <li><a href="#">Notre charisme</a></li>
                            <li><a href="#">Reseau scolaire</a></li>
                        </ul>
                    </div><!-- End footer links column-->
                    <div class="col-lg-4 col-md-3 footer-links">
                        <h4>Horaires</h4>
                        <ul>
                            <li><strong>Lundi - Vendredi :</strong> 07h - 12h / 14h - 17h</li>
                        </ul><br>
                        <h4>Inscrivez-vous à notre Newsletter</h4>
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        <form action="{{ route('newsletter.store') }}" method="post" class="php-email-form">
                            @csrf
                            <div class="row gy-3">
                                <div class="col-md-12">
                                    <input type="email" class="form-control email-custom text-light" name="email"
                                        placeholder="Email *" required>
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-custom w-100">S'abonner</button>
                                </div>
                            </div>
                        </form>
                    </div><!-- End footer links column -->
                </div>
            </div>
        </div>

        <div class="footer-legal text-center position-relative">
            <div class="container">
                <div class="copyright">
                    &copy; Copyright <strong><span>Parrainages Enfants</span></strong>.Tous droits réservés.
                </div>
                <div class="credits">
                    Designed by <a href="https://www.facebook.com/share/16N3LEWrXp/?mibextid=wwXIfr">Youssef-Technologies_+22651954524</a>
                </div>
            </div>
        </div>

    </footer>
    <!-- End Footer -->
    <!-- End Footer -->


    <a href="#" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="{{asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('assets/vendor/aos/aos.js')}}"></script>
    <script src="{{asset('assets/vendor/glightbox/js/glightbox.min.js')}}"></script>
    <script src="{{asset('assets/vendor/isotope-layout/isotope.pkgd.min.js')}}"></script>
    <script src="{{asset('assets/vendor/swiper/swiper-bundle.min.js')}}"></script>
    <script src="{{asset('assets/vendor/purecounter/purecounter_vanilla.js')}}"></script>

    <script src="{{asset('assets/js/main.js')}}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const data = {
                user_id: 1,  // Remplace par l'ID r�el de l'utilisateur
                page: window.location.pathname  // La page actuellement visit�e
            };

            fetch('/track-visit', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json; charset=UTF-8'
                },
                credentials: 'same-origin',
                body: JSON.stringify(data)  // Envoie les donn�es ici
            })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => {
                            throw new Error(err.error || 'Erreur inconnue');
                        });
                    }
                    return response.json();
                })
                .then(data => console.log(data.message))
                .catch(error => console.error('Erreur lors du suivi de la visite :', error.message));
        });
    </script>
</body>

</html>
