@extends('master.master')
@section('content')

<div class="page-heading">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="header-text">
                    <h2>Nos Services</h2>
                    <div class="div-dec"></div>
                    <p style="color:#fff; margin-top:10px;">
                        Des solutions complètes en matériaux et équipements techniques
                        pour vos projets professionnels et industriels
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ***** SERVICES PRINCIPAUX ***** -->
<section class="main-services">
    <div class="container">
        <div class="row">

            <!-- SERVICE 1 -->
            <div class="col-lg-12">
                <div class="service-item">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="left-image">
                                <img src="assets/images/service-image-01.jpg" alt="">
                            </div>
                        </div>
                        <div class="col-lg-6 align-self-center">
                            <div class="right-text-content">
                                <i class="fas fa-bolt" style="color:#0768c3; background-color:#b6d4e9 !important;"></i>
                                <h4>Électricité – Haute & Moyenne Tension</h4>
                                <p>
                                    Fourniture de câbles électriques HT et MT, matériels de ligne
                                    et équipements électriques conformes aux normes en vigueur.
                                    Nos solutions sont adaptées aux projets industriels,
                                    énergétiques et d’infrastructures.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SERVICE 2 -->
            <div class="col-lg-12">
                <div class="service-item">
                    <div class="row">
                        <div class="col-lg-6 align-self-center">
                            <div class="left-text-content">
                                <i class="fas fa-hard-hat" style="color:#0768c3; background-color:#b6d4e9 !important;"></i>
                                <h4>Matériaux de construction & plomberie</h4>
                                <p>
                                    Vente de matériaux de construction, tuyauteries,
                                    raccords et accessoires de plomberie pour les
                                    travaux de bâtiment, génie civil et installations
                                    domestiques ou industrielles.
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="right-image">
                                <img src="assets/images/service-image-02.jpg" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SERVICE 3 -->
            <div class="col-lg-12">
                <div class="service-item last-service">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="left-image">
                                <img src="assets/images/service-image-03.jpg" alt="">
                            </div>
                        </div>
                        <div class="col-lg-6 align-self-center">
                            <div class="right-text-content">
                                <i class="fas fa-shield-alt" style="color:#0768c3; background-color:#b6d4e9 !important;"></i>
                                <h4>Froid, télécommunications & sécurité</h4>
                                <p>
                                    Vente de matériels de froid et climatisation,
                                    équipements téléphoniques et solutions de sécurité
                                    incluant barbelés et dispositifs de protection
                                    pour sites et chantiers.
                                </p>
                            </div>
                        </div>
                    </div>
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
                <h4>Des <em>services fiables</em><br><strong>pour des projets réussis</strong></h4>
            </div>
            <div class="col-lg-7">
                <div class="buttons">
                    <div class="green-button">
                        <a href="{{ route('contact') }}">Demander un devis</a>
                    </div>
                    <div class="orange-button">
                        <a href="{{ route('contact') }}">Nous contacter</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ***** DÉTAILS DES SERVICES ***** -->
<section class="service-details">
    <div class="container">
        <div class="row">

            <div class="col-lg-6 offset-lg-3">
                <div class="section-heading">
                    <h6>Nos domaines d’intervention</h6>
                    <h4 style="text-transform:none;">Des solutions adaptées à chaque besoin</h4>
                </div>
            </div>

            <div class="col-lg-10 offset-lg-1">
                <div class="naccs">
                    <div class="tabs">
                        <div class="row">

                            <div class="col-lg-12">
                                <div class="menu">
                                    <div class="active gradient-border"><span>Électricité</span></div>
                                    <div class="gradient-border"><span>BTP & Plomberie</span></div>
                                    <div class="gradient-border"><span>Froid & Sécurité</span></div>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <ul class="nacc">

                                    <!-- TAB 1 -->
                                    <li class="active">
                                        <div>
                                            <div class="left-image">
                                                <img src="assets/images/service-details-01.jpg" style="width:40%;">
                                            </div>
                                            <div class="right-content">
                                                <h4>Solutions électriques professionnelles</h4>
                                                <p>
                                                    Nous accompagnons les entreprises et projets
                                                    d’infrastructure avec des équipements électriques
                                                    fiables et durables.
                                                </p>
                                                <span>- Câbles HT et MT</span>
                                                <span>- Matériels de ligne électrique</span>
                                                <span class="last-span">- Équipements certifiés</span>
                                            </div>
                                        </div>
                                    </li>

                                    <!-- TAB 2 -->
                                    <li>
                                        <div>
                                            <div class="left-image">
                                                <img src="assets/images/service-details-02.jpg" alt="" style="width:40%;">
                                            </div>
                                            <div class="right-content">
                                                <h4>Matériaux BTP & plomberie</h4>
                                                <p>
                                                    Une large gamme de matériaux pour la construction,
                                                    les réseaux d’eau et les installations sanitaires.
                                                </p>
                                                <span>- Matériaux de construction</span>
                                                <span>- Tuyauteries et raccords</span>
                                                <span class="last-span">- Accessoires plomberie</span>
                                            </div>
                                        </div>
                                    </li>

                                    <!-- TAB 3 -->
                                    <li>
                                        <div>
                                            <div class="left-image">
                                                <img src="assets/images/service-details-03.jpg" style="width:40%;">
                                            </div>
                                            <div class="right-content">
                                                <h4>Froid, télécom & sécurité</h4>
                                                <p>
                                                    Des solutions techniques pour le confort,
                                                    la communication et la sécurisation
                                                    des sites et installations.
                                                </p>
                                                <span>- Matériels de froid</span>
                                                <span>- Équipements téléphoniques</span>
                                                <span class="last-span">- Barbelés & sécurité</span>
                                            </div>
                                        </div>
                                    </li>

                                </ul>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ***** PARTENAIRES ***** -->
<section class="partners">
    <div class="container">
        <div class="row">
        </div>
    </div>
</section>

@endsection
