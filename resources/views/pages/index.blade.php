@extends('master.master')
@section('content')

<!-- ***** Main Banner Area Start ***** -->
<div class="swiper-container" id="top">
    <div class="swiper-wrapper">

        <!-- SLIDE 1 -->
        <div class="swiper-slide">
            <div class="slide-inner" style="background-image:linear-gradient(rgba(22, 25, 33, 0.8), rgba(22, 25, 33, 0.8)),url(assets/images/slide-01.jpg);">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="header-text"><br><br><br>
                                <h2>Des <em>solutions fiables</em><br>&amp; des <em>matériaux de qualité</em></h2>
                                <div class="div-dec"></div>
                                <p>
                                    Spécialisés dans la vente de matériaux de construction,
                                    d’électricité, de plomberie, de télécommunications,
                                    de froid et de sécurité, nous accompagnons vos projets
                                    avec des équipements performants et durables.
                                </p>
                                <div class="buttons">
                                    <div class="green-button">
                                        <a href="{{ route('services') }}">Découvrir nos services</a>
                                    </div>
                                    <div class="orange-button">
                                        <a href="{{ route('contact') }}">Nous contacter</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SLIDE 2 -->
        <div class="swiper-slide">
            <div class="slide-inner" style="background-image:linear-gradient(rgba(22, 25, 33, 0.8), rgba(22, 25, 33, 0.8)),url(assets/images/slide-02.jpg);">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="header-text"><br><br><br><br>
                                <h2><em>Électricité</em> &amp; équipements<br>de <em>haute et moyenne tension</em></h2>
                                <div class="div-dec"></div>
                                <p>
                                    Fourniture de câbles électriques HT et MT,
                                    matériels de ligne et équipements conformes aux normes,
                                    adaptés aux projets industriels et infrastructures.
                                </p>
                                <div class="buttons">
                                    <div class="green-button">
                                        <a href="{{ route('services') }}">Nos solutions</a>
                                    </div>
                                    <div class="orange-button">
                                        <a href="{{ route('contact') }}">Demander un devis</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SLIDE 3 -->
        <div class="swiper-slide">
            <div class="slide-inner" style="background-image:linear-gradient(rgba(22, 25, 33, 0.8), rgba(22, 25, 33, 0.8)),url(assets/images/slide-03.jpg);">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="header-text"><br><br><br>
                                <h2>Matériels <em>techniques</em><br>&amp; solutions <em>professionnelles</em></h2>
                                <div class="div-dec"></div>
                                <p>
                                    Froid industriel, téléphonie, plomberie et sécurité :
                                    un large choix de produits pour les entreprises,
                                    chantiers et particuliers.
                                </p>
                                <div class="buttons">
                                    <div class="green-button">
                                        <a href="{{ route('a-propos') }}">À propos de nous</a>
                                    </div>
                                    <div class="orange-button">
                                        <a href="{{ route('contact') }}">Contact rapide</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="swiper-button-next swiper-button-white"></div>
    <div class="swiper-button-prev swiper-button-white"></div>
</div>
<!-- ***** Main Banner Area End ***** -->

<!-- ***** SERVICES ***** -->
<section class="services" id="services">
    <div class="container">
        <div class="row">

            <div class="col-lg-6">
                <div class="service-item">
                    <i class="fas fa-archive" style="color:#0768c3;"></i>
                    <h4>Matériaux de construction</h4>
                    <p>
                        Fourniture de matériaux pour les travaux de bâtiment,
                        génie civil et chantiers de toutes tailles.
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="service-item">
                    <i class="fas fa-cloud" style="color:#0768c3;"></i>
                    <h4>Électricité HT & MT</h4>
                    <p>
                        Câbles électriques haute et moyenne tension,
                        matériels de ligne et équipements certifiés.
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="service-item">
                    <i class="fas fa-charging-station" style="color:#0768c3;"></i>
                    <h4>Froid & climatisation</h4>
                    <p>
                        Vente de matériels de froid pour usages industriels,
                        commerciaux et résidentiels.
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="service-item">
                    <i class="fas fa-suitcase" style="color:#0768c3;"></i>
                    <h4>Matériels téléphoniques</h4>
                    <p>
                        Solutions de télécommunication adaptées aux besoins
                        professionnels et institutionnels.
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="service-item">
                    <i class="fas fa-archway" style="color:#0768c3;"></i>
                    <h4>Plomberie</h4>
                    <p>
                        Tuyauterie, raccords et accessoires pour installations
                        domestiques et industrielles.
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="service-item">
                    <i class="fas fa-puzzle-piece" style="color:#0768c3;"></i>
                    <h4>Sécurité & protection</h4>
                    <p>
                        Barbelés et matériels de sécurité pour la protection
                        des sites, chantiers et infrastructures.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ***** CTA ***** -->
<section class="simple-cta">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <h4>Des <em>équipements fiables</em><br><strong>pour des projets durables</strong></h4>
            </div>
            <div class="col-lg-7">
                <div class="buttons">
                    <div class="green-button">
                        <a href="{{ route('a-propos') }}">Qui sommes-nous</a>
                    </div>
                    <div class="orange-button">
                        <a href="{{ route('contact') }}">Demander un devis</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ***** ABOUT / EXPERTISE ***** -->
<section class="about-us" id="about">
    <div class="container">
        <div class="row align-items-center">

            <!-- Image -->
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="about-image">
                    <img src="assets/images/magasin.jpg" alt="Notre expertise" class="img-fluid">
                </div>
            </div>

            <!-- Contenu -->
            <div class="col-lg-6">
                <div class="section-heading mb-3">
                    <h4 style="text-transform:none;">Une expertise technique au service de vos projets</h4>
                </div>
                <br>
                <p>
                    Forts de notre expérience et de notre connaissance du terrain,
                    nous accompagnons nos clients avec des solutions fiables,
                    conformes aux normes et adaptées aux exigences techniques
                    de chaque projet.
                </p>

                <ul class="about-list">
                    <li>✔ Matériaux de qualité et durables</li>
                    <li>✔ Conseils techniques professionnels</li>
                    <li>✔ Disponibilité des produits</li>
                    <li>✔ Respect des délais de livraison</li>
                </ul>

                <div class="green-button mt-3">
                    <a href="{{ route('services') }}">Découvrir nos services</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ***** ABOUT CSS ***** -->
<style>
    .about-image img {
        width: 100%;
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }

    .about-list {
        padding-left: 0;
        margin-top: 15px;
    }

    .about-list li {
        list-style: none;
        margin-bottom: 8px;
        font-weight: 500;
        color: #333;
    }
</style>


<!-- ***** PARTNERS ***** -->
<section class="partners">
    <div class="container">
        <!-- <div class="row">
            <div class="col-lg-2 col-sm-4 col-6"><div class="item"><img src="assets/images/client-01.png" alt=""></div></div>
            <div class="col-lg-2 col-sm-4 col-6"><div class="item"><img src="assets/images/client-01.png" alt=""></div></div>
            <div class="col-lg-2 col-sm-4 col-6"><div class="item"><img src="assets/images/client-01.png" alt=""></div></div>
            <div class="col-lg-2 col-sm-4 col-6"><div class="item"><img src="assets/images/client-01.png" alt=""></div></div>
            <div class="col-lg-2 col-sm-4 col-6"><div class="item"><img src="assets/images/client-01.png" alt=""></div></div>
            <div class="col-lg-2 col-sm-4 col-6"><div class="item"><img src="assets/images/client-01.png" alt=""></div></div>
        </div>-->
    </div>
</section>

@endsection
