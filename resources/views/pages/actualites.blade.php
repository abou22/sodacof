@extends('master.master')
@section('content')

<!-- ***** Page Heading ***** -->
<div class="page-heading">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="header-text">
                    <h2>Actualités</h2>
                    <div class="div-dec"></div>
                    <p style="color:#fff;margin-top:10px;">
                        Restez informé de nos dernières nouvelles et mises à jour.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ***** Actualités Section Verticale ***** -->
<section class="news-section-vertical">
    <div class="container">
        <div class="row">

            <!-- Article 1 -->
            <div class="col-lg-12">
                <div class="news-item-vertical">
                    <div class="news-image">
                        <img src="assets/images/plateforme.png" alt="Actualité 1">
                    </div>
                    <div class="news-content">
                        <span class="news-date" style="color:#0768c3 !important;">31 Janvier 2026</span>
                        <h4><a href="#" style="color:#0768c3 !important;">Lancement de notre plateforme web</a></h4>
                        <p>Nous lançons notre nouvelle plateforme web afin d'améliorer notre visibilité en ligne et de mieux présenter nos services à nos clients. Cette plateforme moderne nous permettra d'être accessibles, interactifs et proches de notre communauté.</p>
                        <div class="read-more">
                            <a href="#" style="color:#0768c3 !important;">Lire plus</a>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Article 2 
            <div class="col-lg-12">
                <div class="news-item-vertical">
                    <div class="news-image">
                        <img src="assets/images/service-image-02.jpg" alt="Actualité 2">
                    </div>
                    <div class="news-content">
                        <span class="news-date">20 Jan 2026</span>
                        <h4><a href="#">Partenariat stratégique avec une fintech locale</a></h4>
                        <p>Nous avons conclu un partenariat pour améliorer l'accès aux services financiers numériques pour nos clients.</p>
                        <div class="read-more">
                            <a href="#">Lire plus</a>
                        </div>
                    </div>
                </div>
            </div>-->

            <!-- Article 3 
            <div class="col-lg-12">
                <div class="news-item-vertical">
                    <div class="news-image">
                        <img src="assets/images/service-image-03.jpg" alt="Actualité 3">
                    </div>
                    <div class="news-content">
                        <span class="news-date">10 Jan 2026</span>
                        <h4><a href="#">Conseils pour sécuriser vos crypto-monnaies</a></h4>
                        <p>Protégez vos actifs numériques grâce à nos recommandations pour un stockage sûr et sécurisé de vos cryptos.</p>
                        <div class="read-more">
                            <a href="#">Lire plus</a>
                        </div>
                    </div>
                </div>
            </div>-->

        </div>

        <!-- Pagination Moderne -->
        <div class="row">
            <div class="col-lg-12 text-center mt-4">
                <ul class="pagination-modern">
                    <li class="disabled"><a href="#">&laquo;</a></li>
                    <li class="active"><a href="#">1</a></li>
                    <!--<li><a href="#">2</a></li>
                    <li><a href="#">3</a></li>-->
                    <li><a href="#">&raquo;</a></li>
                </ul>
            </div>
        </div>

        <style>
            .pagination-modern {
                list-style: none;
                display: inline-flex;
                padding: 0;
                margin: 0;
            }

            .pagination-modern li {
                margin: 0 5px;
            }

            .pagination-modern li a {
                display: block;
                padding: 8px 16px;
                background-color: #f0f0f0;
                color: #0768c3; /* Bleu entreprise */
                border-radius: 10px;
                text-decoration: none;
                font-weight: 600;
                box-shadow: 0 2px 6px rgba(0,0,0,0.1);
                transition: all 0.3s ease;
            }

            .pagination-modern li a:hover {
                background-color: #007BFF;
                color: #fff;
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            }

            .pagination-modern li.active a {
                background-color: #0768c3;
                color: #fff;
            }

            .pagination-modern li.disabled a {
                background-color: #e0e0e0;
                color: #999;
                pointer-events: none;
                cursor: default;
            }
        </style>
    </div>
</section>

<!-- ***** Partenaires ***** -->
<section class="partners">
    <div class="container">
        <div class="row">
        </div>
    </div>
</section>

<!-- ***** Styles pour Actualités Verticales ***** -->
<style>
.news-item-vertical {
    display: flex;
    flex-direction: row;
    background-color: #f9f9f9;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    margin-bottom: 30px;
    overflow: hidden;
    transition: transform 0.3s;
}

.news-item-vertical:hover {
    transform: translateY(-5px);
}

.news-image img {
    width: 300px;
    object-fit: cover;
    height: 200px;
}

.news-content {
    padding: 20px;
    flex: 1;
}

.news-content h4 {
    margin-top: 0;
    margin-bottom: 10px;
    font-size: 1.4rem;
}

.news-content p {
    margin-bottom: 10px;
}

.news-date {
    display: block;
    color: #007BFF; /* Couleur bleue pour les dates */
    font-weight: bold;
    margin-bottom: 5px;
}

.read-more a {
    color: #007BFF;
    font-weight: 600;
    text-decoration: none;
}

.read-more a:hover {
    text-decoration: underline;
}
</style>

@endsection
