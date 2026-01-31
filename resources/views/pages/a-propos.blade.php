@extends('master.master')
@section('content')
  <div class="page-heading">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="header-text">
            <h2>À Propos</h2>
            <div class="div-dec"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <section class="top-section">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <div class="left-image">
            <img src="assets/images/teams.jpg" alt="">
          </div>
        </div>
        <div class="col-lg-6 align-self-center">
          <div class="accordions is-first-expanded">

            <article class="accordion">
              <div class="accordion-head">
                  <span>Notre Entreprise</span>
                  <span class="icon">
                      <i class="icon fa fa-chevron-right"></i>
                  </span>
              </div>
              <div class="accordion-body">
                  <div class="content">
                      <p>
                        Nous sommes une entreprise spécialisée dans la vente et la distribution de matériaux de construction et d’équipements techniques destinés aux professionnels et aux particuliers.
                        <br><br>
                        Grâce à notre expertise et à un réseau de fournisseurs fiables, nous proposons des produits conformes aux normes en vigueur et adaptés aux exigences des chantiers modernes.
                      </p>
                  </div>
              </div>
            </article>

            <article class="accordion">
              <div class="accordion-head">
                  <span>Nos Domaines d’Activité</span>
                  <span class="icon">
                      <i class="icon fa fa-chevron-right"></i>
                  </span>
              </div>
              <div class="accordion-body">
                  <div class="content">
                      <p>
                        Nos activités couvrent plusieurs secteurs clés : électricité (câbles moyenne et haute tension, matériels de ligne), matériels de froid, équipements téléphoniques, plomberie et matériels de sécurité.
                        <br><br>
                        Nous accompagnons nos clients avec des solutions fiables, durables et adaptées à leurs besoins techniques.
                      </p>
                  </div>
              </div>
            </article>

            <article class="accordion">
              <div class="accordion-head">
                  <span>Notre Engagement</span>
                  <span class="icon">
                      <i class="icon fa fa-chevron-right"></i>
                  </span>
              </div>
              <div class="accordion-body">
                  <div class="content">
                      <p>
                        Nous mettons un point d’honneur à offrir des produits de qualité, un service client réactif et des conseils professionnels.
                        <br><br>
                        Notre objectif est de bâtir des partenariats durables fondés sur la confiance, la transparence et la satisfaction de nos clients.
                      </p>
                  </div>
              </div>
            </article>

          </div>
        </div>
      </div>
    </div>
  </section>  

  <section class="simple-cta">
    <div class="container">
      <div class="row">
        <div class="col-lg-5">
          <h4>Des <em>solutions fiables</em> pour vos <strong>projets</strong></h4>
        </div>
        <div class="col-lg-7">
          <div class="buttons">
            <div class="green-button">
              <a href="{{ url('/services') }}">Nos Services</a>
            </div>
            <div class="orange-button">
              <a href="{{ url('/contact') }}">Nous Contacter</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="what-we-do">
    <div class="container">
      <div class="row">
        <div class="col-lg-5">
          <div class="left-content">
            <h4>Pourquoi nous faire confiance ?</h4>
            <p>
              Nous accompagnons nos clients à chaque étape de leurs projets, depuis le choix des équipements jusqu’à la livraison.
              <br><br>
              Notre approche repose sur l’écoute, la qualité des produits et le respect des délais.
            </p>
            <div class="green-button">
              <a href="{{ url('/contact') }}">Demander un devis</a>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="right-items">
            <div class="row">
              <div class="col-lg-6">
                <div class="item">
                  <em>01</em>
                  <h4>Analyse du besoin</h4>
                  <p>Étude précise de vos besoins techniques et de vos contraintes.</p>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="item">
                  <em>02</em>
                  <h4>Conseil & orientation</h4>
                  <p>Proposition de solutions adaptées et conformes aux normes.</p>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="item">
                  <em>03</em>
                  <h4>Fourniture matériel</h4>
                  <p>Produits fiables, durables et disponibles rapidement.</p>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="item">
                  <em>04</em>
                  <h4>Suivi & satisfaction</h4>
                  <p>Accompagnement après-vente et relation de confiance.</p>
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
