<!DOCTYPE html>
<html class="wide wow-animation" lang="en">
  <head>
    <title>Contactez-nous</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" href="image/logo site.png" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Montserrat:300,400,700%7CPoppins:300,400,500,700,900">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/fonts.css">
    <link rel="stylesheet" href="css/style.css">
    <style>.ie-panel{display: none;background: #212121;padding: 10px 0;box-shadow: 3px 3px 5px 0 rgba(0,0,0,.3);clear: both;text-align:center;position: relative;z-index: 1;} html.ie-10 .ie-panel, html.lt-ie-10 .ie-panel {display: block;}</style>
  </head>

  <body>
    <?php include 'layout/loading.php'; ?>
    
      <header class="section page-header">
        <!--RD Navbar-->
        <?php include 'layout/navbar1.php'; ?>

        <?php include 'layout/navbar2 contacts.php'; ?>
      </header>

      <section class="section section-intro context-dark">
        <div class="intro-bg" style="background: url(image/contact.jpg) no-repeat;background-size:cover;background-position: top center;"></div>
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-xl-8 text-center">
              <h1 class="font-weight-bold wow fadeInLeft">Contactez-nous</h1>
              <p class=" wow fadeInRight">Vous avez un projet, une question ou besoin d’un accompagnement ? <br> Notre équipe est à votre écoute pour vous proposer des solutions adaptées à vos besoins.</p>
            </div>
          </div>
        </div>
      </section>
      <!--Mailform-->
      <section class="section section-md">

              <h1 class="wow fadeInLeft" style="text-align: center; font-size: 24px; color: #000;">Remplissez le formulaire ci-dessous et <br> notre équipe vous répondra dans les plus brefs délais.</h1>
              
        <div class="container">
          <!--RD Mailform-->
          <div class="row justify-content-center">
            <div class="col-xl-6 col-md-8 col-12">
              <form class="rd-mailform text-left" data-form-output="form-output-global" data-form-type="contact" method="post" action="bat/rd-mailform.php">
                <div class="form-wrap">
                  <label class="form-label" for="contact-name">Nom<span class="req-symbol">*</span></label>
                  <input class="form-input" id="contact-name" type="text" name="name" data-constraints="@Required">
                </div>
                <div class="form-wrap">
                  <label class="form-label" for="contact-phone">Phone<span class="req-symbol">*</span></label>
                  <input class="form-input" id="contact-phone" type="text" name="phone" data-constraints="@Required @PhoneNumber">
                </div>
                <div class="form-wrap">
                  <label class="form-label" for="contact-email">E-Mail<span class="req-symbol">*</span></label>
                  <input class="form-input" id="contact-email" type="email" name="email" data-constraints="@Required @Email">
                </div>
                <div class="form-wrap">
                  <label class="form-label label-textarea" for="contact-message">Message<span class="req-symbol">*</span></label>
                  <textarea class="form-input" id="contact-message" name="message" data-constraints="@Required"></textarea>
                </div>
                <!--Google captcha-->
                <div class="form-wrap text-left form-validation-left">
                  <div class="recaptcha" id="captcha1" data-sitekey="6LfZlSETAAAAAC5VW4R4tQP8Am_to4bM3dddxkEt"></div>
                </div>
                <div class="form-button group-sm text-center text-lg-left">
                  <button class="button button-primary" type="submit">Envoyez</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </section>
      <!--Google Map-->
      <section class="section">
  <div id="map" style="width:100%;height:400px;"></div>
</section>

<script>
  function initMap() {
    // Coordonnées extraites du lien Google Maps
    const location = { lat: 12.3106654, lng: -1.5671342 };

    // Création de la carte
    const map = new google.maps.Map(document.getElementById("map"), {
      zoom: 12,
      center: location,
      styles: [
        { featureType: "landscape", stylers: [{ saturation: -100 }, { lightness: 60 }] },
        { featureType: "road.local", stylers: [{ saturation: -100 }, { lightness: 40 }, { visibility: "on" }] },
        { featureType: "transit", stylers: [{ saturation: -100 }, { visibility: "simplified" }] },
        { featureType: "administrative.province", stylers: [{ visibility: "off" }] },
        { featureType: "water", stylers: [{ visibility: "on" }, { lightness: 30 }] },
        { featureType: "road.highway", elementType: "geometry.fill", stylers: [{ color: "#ef8c25" }, { lightness: 40 }] },
        { featureType: "road.highway", elementType: "geometry.stroke", stylers: [{ visibility: "off" }] },
        { featureType: "poi.park", elementType: "geometry.fill", stylers: [{ color: "#b6c54c" }, { lightness: 40 }, { saturation: -40 }] }
      ]
    });

    // Ajout du marqueur
    new google.maps.Marker({
      position: location,
      map: map,
      title: "Koudami Multi-Services Localisation"
    });
  }
</script>

<!-- Chargement de l’API Google Maps avec ta clé -->
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC3TECHOSTxu7GOJ7u9afbRtMVv3ZJV8NU&callback=initMap"></script>
      </section>
     <?php include 'layout/footer.php'; ?>
      