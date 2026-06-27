<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $stmt = $conn->prepare(
        "INSERT INTO contacts(name,email,message) VALUES(?,?,?)"
    );

    $stmt->bind_param("sss", $name, $email, $message);

    if($stmt->execute()){

        echo "
        <script>
            alert('✅ Message Sent Successfully!');
            window.location.href='contact.php';
        </script>
        ";
        exit();

    } else {

        echo "
        <script>
            alert('❌ Error Sending Message!');
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products | E-Commerce</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body id="top">

<!-- ================= HEADER STARTS ================= -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <a class="navbar-brand" href="index.php">
    <img src="assets/images/logo.jpg" width="120" alt="logo">
  </a>

  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav mx-auto">
      <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
      <li class="nav-item active"><a class="nav-link" href="product.html">Products</a></li>
      <li class="nav-item"><a class="nav-link" href="category.html">Category</a></li>
      <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
      <li class="nav-item"><a class="nav-link" href="about.html">About Us</a></li>
    </ul>

    <a href="cart.php" class="btn btn-outline-primary">
      <i class="fas fa-shopping-cart"></i>
    </a>
  </div>
</nav>
<!-- ================= HEADER ENDS ================= -->


<!-- ================= CONTACT SECTION ================= -->
<section class="py-5" id="contact">
  <div class="container">

    <!-- ===== Feature Boxes ===== -->
    <div class="row text-center mb-5">

      <!-- Let's Talk -->
      <div class="col-md-4 col-12 mb-4">
        <div class="border border-success rounded shadow p-4 h-100">
          <div class="mb-3">
            <i class="fas fa-phone-alt fa-3x"></i>
          </div>
          <h5>Let’s Talk</h5>
          <p class="mb-0">Phone: <strong>+91 98765 43210</strong></p>
        </div>
      </div>

      <!-- Drop a Line -->
      <div class="col-md-4 col-12 mb-4">
        <div class="border border-primary rounded shadow p-4 h-100">
          <div class="mb-3">
            <i class="fas fa-envelope fa-3x"></i>
          </div>
          <h5>Drop a Line</h5>
          <p class="mb-0">Email: <strong>xyz@gmail.com</strong></p>
        </div>
      </div>

      <!-- 24x7 Support -->
      <div class="col-md-4 col-12 mb-4">
        <div class="border border-danger rounded shadow p-4 h-100">
          <div class="mb-3">
            <i class="fas fa-headset fa-3x"></i>
          </div>
          <h5>24×7 Support</h5>
          <p class="mb-0">Customer Care: <strong>1800 101 303</strong></p>
        </div>
      </div>

    </div>

    <!-- ===== Contact Form Box ===== -->
    <div class="row justify-content-center">
      <div class="col-md-8 col-12">
        <div class="border rounded shadow p-4">
          <h4 class="text-center mb-4">Send Us a Message</h4>

          <form action="contact.php" method="POST">

    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" class="form-control"
               placeholder="Enter your name" required>
    </div>

    <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" class="form-control"
               placeholder="Enter your email" required>
    </div>

    <div class="form-group">
        <label>Message</label>
        <textarea name="message" class="form-control" rows="4"
                  placeholder="Type your message" required></textarea>
    </div>

    <div class="text-center">
        <button type="submit" class="btn btn-primary px-5">
            Submit
        </button>
    </div>

</form>

        </div>
      </div>
    </div>

  </div>
</section>
<!-- ================= CONTACT SECTION END ================= -->


<!-- ================= FOOTER ================= -->
<footer class="pt-5" style="background:#f8f9fa;">
    <div class="container">
      <div class="row">

        <div class="col-md-3">
          <img src="assets/images/logo.jpg" width="140">
          <p class="mt-3">Quality products. Secure payments. Fast delivery.</p>
        </div>

        <div class="col-md-3">
          <h5>Quick Links</h5>
          <ul class="list-unstyled">
            <li>About</li>
            <li>Offers & Discounts</li>
            <li>Get Coupon</li>
            <li>Contact Us</li>
          </ul>
        </div>

        <div class="col-md-3">
          <h5>New Products</h5>
          <ul class="list-unstyled">
            <li>Woman Cloth</li>
            <li>Fashion Accessories</li>
            <li>Man Accessories</li>
            <li>Rubber made Toys</li>
          </ul>
        </div>

        <div class="col-md-3">
          <h5>Support</h5>
          <ul class="list-unstyled">
            <li>FAQs</li>
            <li>Terms & Conditions</li>
          </ul>
        </div>

      </div>
    </div>
  </footer>

  <!-- Bootstrap JS (REQUIRED for navbar toggle) -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>