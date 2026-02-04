@extends('master.master')
@section('content')

<div class="page-heading">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="header-text">
          <h2>Contact & Demande de devis</h2>
          <div class="div-dec"></div>
          <p style="color:#fff;margin-top:10px;">
            Besoin d’informations ou d’un devis ? Notre équipe vous répond rapidement.
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ***** MAP & CONTACT INFO ***** -->
<section class="map">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div id="map">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3897.144622472806!2d-1.5259887249335753!3d12.373243287889876!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMTLCsDIyJzIzLjciTiAxwrAzMScyNC4zIlc!5e0!3m2!1sfr!2sbf!4v1770201397929!5m2!1sfr!2sbf"
            width="100%"
            height="450px"
            frameborder="0"
            style="border:0; border-radius: 5px; position: relative; z-index: 2;"
            allowfullscreen="">
          </iframe>
        </div>
      </div>

      <div class="col-lg-10 offset-lg-1">
        <div class="row">
          <div class="col-lg-4">
            <div class="info-item">
              <i class="fa fa-envelope"></i>
              <h4>Email professionnel</h4>
              <a href="mailto:contact@sodacof.com">contact@sodacof.com</a>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="info-item">
              <i class="fa fa-phone"></i>
              <h4>Téléphone</h4>
              <a href="tel:25307254">25 30 72 54</a>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="info-item">
              <i class="fa fa-map-marked-alt"></i>
              <h4>Adresse</h4>
              <a href="#">Ouagadougou, Burkina Faso</a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ***** CONTACT / DEVIS FORM ***** -->
<section class="contact-us-form" style="background-color: #f7f7f7; padding: 60px 0;">
  <div class="container">
    <div class="row">

      <div class="col-lg-6 offset-lg-3">
        <div class="section-heading">
          <h6>Contact & Devis</h6>
          <h4 style="text-transform:none;">Laissez-nous un message ou demandez un devis</h4>
          <p>Remplissez le formulaire ci-dessous pour toute information ou demande de devis.</p>
        </div>
      </div>

      <div class="col-lg-10 offset-lg-1">
        <form id="contact" action="" method="post">
          @csrf
          <div class="row g-3">

            <div class="col-lg-6">
              <fieldset>
                <input type="text" name="nom" id="nom" placeholder="Nom & Prénom" required
                       style="width:100%; padding:12px 15px; border:none; border-radius:8px; background:#eaeaea;">
              </fieldset>
            </div>

            <div class="col-lg-6">
              <fieldset>
                <input type="text" name="telephone" id="telephone" placeholder="Téléphone" required
                       style="width:100%; padding:12px 15px; border:none; border-radius:8px; background:#eaeaea;">
              </fieldset>
            </div>

            <div class="col-lg-6">
              <fieldset>
                <input type="email" name="email" id="email" placeholder="Adresse e-mail" required
                       style="width:100%; padding:12px 15px; border:none; border-radius:8px; background:#eaeaea;">
              </fieldset>
            </div>

            <div class="col-lg-6">
              <fieldset class="custom-select-wrapper">
                <select name="type_demande" id="type_demande" required
                        style="width:100%; padding:12px 15px; border:none; border-radius:8px; background:#eaeaea; -webkit-appearance:none; -moz-appearance:none; appearance:none;">
                  <option value="" disabled selected>Type de demande</option>
                  <option value="information">Message / Information</option>
                  <option value="devis">Demande de devis</option>
                </select>
              </fieldset>
            </div>

            <div class="col-lg-12">
              <fieldset class="custom-select-wrapper">
                <select name="service" id="service" required
                        style="width:100%; padding:12px 15px; border:none; border-radius:8px; background:#eaeaea; -webkit-appearance:none; -moz-appearance:none; appearance:none;">
                  <option value="" disabled selected>Service concerné</option>
                  <option value="construction">Matériaux de construction</option>
                  <option value="electricite">Électricité (MT / HT)</option>
                  <option value="froid">Matériels de froid</option>
                  <option value="telecom">Matériels téléphoniques</option>
                  <option value="plomberie">Plomberie</option>
                  <option value="securite">Matériels de sécurité (barbelés)</option>
                </select>
              </fieldset>
            </div>

            <div class="col-lg-12">
              <fieldset>
                <textarea name="message" id="message" placeholder="Décrivez votre besoin ou laissez-nous un message..." required
                          style="width:100%; padding:12px 15px; border:none; border-radius:8px; background:#eaeaea; min-height:150px;"></textarea>
              </fieldset>
            </div>

            <div class="col-lg-12 text-center">
              <fieldset>
                <button type="submit" id="form-submit" class="orange-button"
                        style="padding:12px 40px; border-radius:8px;">Envoyer</button>
              </fieldset>
            </div>

          </div>
        </form>
      </div>

    </div>
  </div>

  <style>
    /* Flèche pour les select */
    .custom-select-wrapper {
      position: relative;
    }
    .custom-select-wrapper select {
      cursor: pointer;
    }
    .custom-select-wrapper::after {
      content: "\25BC"; /* flèche vers le bas Unicode */
      position: absolute;
      top: 50%;
      right: 15px;
      transform: translateY(-50%);
      pointer-events: none;
      font-size: 14px;
      color: #555;
    }
  </style>
</section>

<!-- ***** PARTENAIRES ***** -->
<section class="partners">
    <div class="container">
        <div class="row">
        </div>
    </div>
</section>

@endsection
