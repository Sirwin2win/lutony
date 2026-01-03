<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Properties - EstateAgency Bootstrap Template</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
    <link href="assets/img/logo.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: EstateAgency
  * Template URL: https://bootstrapmade.com/real-estate-agency-bootstrap-template/
  * Updated: Aug 09 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="properties-page">

      <?php
include 'header.php';
?>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Properties</h1>
              <p class="mb-0">Lutony <span style='color:#2eca6a'>Geo</span> is a result-oriented Nigerian realtor dedicated to connecting people,
                 businesses, and investors with exceptional property opportunities.
                  We specialize in delivering carefully selected residential, commercial, and 
                  investment properties that combine quality, security, and long-term value.</p>
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Properties</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <!-- Real Estate Section -->
    <section id="real-estate" class="real-estate section">
      <div class="container">

        <div class="row" id='row'></div>
      </div>

    </section><!-- /Real Estate Section -->

  </main>

  <script>
    /* load products */
// function loadProducts(){
  fetch("api/getProducts.php")
  .then(res => res.json())
  .then(json => json.forEach((product)=>{
    // console.log(product)
    // Getting div element with id row
    const row = document.getElementById('row')
    // creating div element with class 'col-sm-4' and appending to the row
      const col4 = document.createElement('div')
      col4.classList.add('col-sm-4')
      row.appendChild(col4)
      // creating a div element with a class 'card' and append to  col4
      const card = document.createElement('div')
      card.classList.add('card')
      card.style.width = '18rem'
      card.style.borderRadius = '15px'
      col4.appendChild(card)
      // create image with class 'card-img-top' and append to child
      const img = document.createElement('img')
      img.classList.add('card-img-top')
      img.src= `uploads/${product.image}`
      card.appendChild(img)
      // create a div with a class 'card-body' and append to card
      const cardBody = document.createElement('div')
      cardBody.classList.add('card-body')
      card.appendChild(cardBody)
      //create an h5 element with a class 'card-title' and append to cardBody
      const h5 = document.createElement('h5')
      h5.classList.add('card-title')
      h5.textContent = product.name
      h5.style.color = '#fff'
      cardBody.appendChild(h5)
      // create a span element for price and appent to cardBody
      const span = document.createElement('span')
      span.textContent = `₦ ${product.price} Million`
      span.style.color = '#fff'
      cardBody.appendChild(span)
      const br = document.createElement('br')
      cardBody.appendChild(br)
      // create an a element with class 'btn btn-primary'
      const a = document.createElement('a')
      a.classList.add('btn')
      // a.classList.add('btn-primary')
      a.style.backgroundColor = '#2eca6a'
      a.style.marginTop = '10px'
      a.textContent = 'Read more'
      cardBody.appendChild(a)
  }));
// }


  </script>

    <?php
include 'footer.php';
?>
  
  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>