<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login-form.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel='stylesheet' href='bootstrap/css/bootstrap.min.css' />
    <script src='bootstrap/js/bootstrap.bundle.min.js'></script>
</head>
<body>
<h2>Welcome, <?= $_SESSION['name'] ?></h2>
<a href="logout.php">Logout</a>

<div class="d-flex align-items-start">
  <div class="nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
    <button class="nav-link active" id="v-pills-home-tab" data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home" aria-selected="true">Manage Products</button>
    <button class="nav-link" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="false">Manage Category</button>
    <button class="nav-link" id="v-pills-disabled-tab" data-bs-toggle="pill" data-bs-target="#v-pills-disabled" type="button" role="tab" aria-controls="v-pills-disabled" aria-selected="false" disabled>Disabled</button>
    <button class="nav-link" id="v-pills-messages-tab" data-bs-toggle="pill" data-bs-target="#v-pills-messages" type="button" role="tab" aria-controls="v-pills-messages" aria-selected="false">Messages</button>
    <button class="nav-link" id="v-pills-settings-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settings" type="button" role="tab" aria-controls="v-pills-settings" aria-selected="false">Settings</button>
  </div>
  <div class="tab-content" id="v-pills-tabContent">
    <!-- Manage Product page info -->
    <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab" tabindex="0">
            <table id='table' class='table'>
                <tr>
        <thead>
            <th>ID</th>
            <th>NAME</th>
            <th>IMAGE</th>
            <th>PRICE</th>
            <th>ACTION</th>
        </thead>
    </tr>
    <tbody>
<tr id='tr'>

</tr>
</tbody>
</table>
    </div>
    <!-- Manage Product page info ended -->

    <!-- Manage Category page info started -->
    <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab" tabindex="0">

    <table class='table'>
                <tr>
        <thead>
            <th>ID</th>
            <th>NAME</th>
            <th>ACTION</th>
        </thead>
    </tr>
    <tbody>
<tr id='cat'>

</tr>
</tbody>
</table>
    </div>
    <!-- Manage category page info ended -->
    <div class="tab-pane fade" id="v-pills-disabled" role="tabpanel" aria-labelledby="v-pills-disabled-tab" tabindex="0">...</div>
    <div class="tab-pane fade" id="v-pills-messages" role="tabpanel" aria-labelledby="v-pills-messages-tab" tabindex="0">...</div>
    <div class="tab-pane fade" id="v-pills-settings" role="tabpanel" aria-labelledby="v-pills-settings-tab" tabindex="0">...</div>
  </div>
</div>


<script>
    /* load products */
const tr = document.getElementById('tr')
const cat = document.getElementById('cat')
  fetch("api/getProducts.php")
  .then(res => res.json())
  .then(json => json.forEach(product => {
     tr.innerHTML += `
      <td>${product.id}</td>
      <td>${product.name}</td>
      <td><img src="uploads/${product.image}" height="80px" width="80px" /></td>
      <td>${product.price}</td>
      <td><a href="#">Edit</a> | <a href='#' >Delete</a></td>
    `
  }))

 /* load categories */
fetch("api/getCategories.php")
.then(res => res.json())
.then(json => json.forEach(category => {
     cat.innerHTML += `
      <td>${category.id}</td>
      <td>${category.name}</td>
      <td><a href="updateCategory-form.php?id=${category.id}">Edit</a> | <button onclick="deleteCategory(${category.id})">Delete</button></td>
    `
  }))


  function deleteCategory(id){
  if(!confirm("Delete this category?")) return;

  const fd = new FormData();
  fd.append("id", id);

  fetch("api/deleteCategory.php", {
    method: "POST",
    body: fd
  })
  .then(res => res.json())
  .then(data => {
    alert(data.message);
    if(data.status === "success"){
     return {message:'Catgeory deleted successfully!'}
    }
  });
}

  </script>
</body>
</html>
