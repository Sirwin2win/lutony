<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Contact - EstateAgency Bootstrap Template</title>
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

<body class="contact-page">
     <?php
include 'header.php';
?>


<section class="vh-110 bg-image my-5">
  <div class="mask d-flex align-items-center h-100 gradient-custom-3">
    <div class="container h-100">
      <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col-12 col-md-9 col-lg-7 col-xl-6">
          <div class="card" style="border-radius: 15px;">
            <div class="card-body p-5">
              <h2 class="text-uppercase text-center mb-5">Create a product</h2>

              <form id="productForm" method="post">

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" name='name' id="name" class="form-control form-control-lg" />
                  <label class="form-label" for="name">Product Title</label>
                </div>
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" name='price' id="price" class="form-control form-control-lg" />
                  <label class="form-label" for="price">Price</label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                 <select name="category_id" id="categorySelect" class="form-control form-control-lg" required>
                    <option value="">Select Category</option>
                    <!-- <label class="form-label" for="form3Example3cg">Category</label> -->
                 </select>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="file" name='image' id="image" class="form-control form-control-lg" />
                  <label class="form-label" for="image">Upload Image</label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <!-- <input type="password" name='password' id="form3Example4cg" class="form-control form-control-lg" /> -->
                  <textarea name="description" id='desc' class="form-control form-control-lg" placeholder="Description"></textarea>
                  <!-- <label class="form-label" for="desc">Description</label> -->
                </div>
                <div data-mdb-input-init class="form-outline">
                  <input type="submit"  class="form-control form-control-lg" />
                </div>
               
              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<script>
const categorySelect = document.getElementById("categorySelect");
const productList = document.getElementById("productList");

/* load categories */
fetch("api/getCategories.php")
.then(res => res.json())
.then(data => {
  data.forEach(cat => {
    categorySelect.innerHTML += `
      <option value="${cat.id}">${cat.name}</option>
    `;
  });
});


/* submit */
document.getElementById("productForm").addEventListener("submit", e => {
  e.preventDefault();

  const formData = new FormData(e.target);

  fetch("api/product.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    alert(data.message);
    if(data.status === "success"){
      e.target.reset();
    //   loadProducts();
    }
  });
});

// loadProducts();
</script>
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
