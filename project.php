<head>
    <title>Nos réalisations</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" href="image/logo.ico" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Montserrat:300,400,700%7CPoppins:300,400,500,700,900">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/fonts.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/project.css">
    <style>.ie-panel{display: none;background: #212121;padding: 10px 0;box-shadow: 3px 3px 5px 0 rgba(0,0,0,.3);clear: both;text-align:center;position: relative;z-index: 1;} html.ie-10 .ie-panel, html.lt-ie-10 .ie-panel {display: block;}</style>
  </head>
<body>
    <?php include 'layout/loading.php'; ?>
    
      <header class="section page-header">
        <!--RD Navbar-->
        <?php include 'layout/navbar1.php'; ?>

        <?php include 'layout/navbar2 project.php'; ?>
      </header>

    <section class="section section-intro context-dark">
        <div class="intro-bg" style="background: url(image/bg-project.jpg) no-repeat;background-size:cover;background-position: top center;"></div>
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-xl-8 text-center">
              <h1 class="font-weight-bold wow fadeInLeft">Nos Réalisations</h1>
              <p class=" wow fadeInRight">Vous avez un projet, une question ou besoin d’un accompagnement ? <br> Notre équipe est à votre écoute pour vous proposer des solutions adaptées à vos besoins.</p>
            </div>
          </div>
        </div>
    </section>

    <section class="section section-md">
      <?php include 'layout/travaux.php'; ?>
    </section>

    <?php include 'layout/footer.php'; ?>
</body>
</html>