<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $country = $_POST['country'];
    $shipping = $_POST['shipping'];
    $address1 = $_POST['address1'];
    $address2 = $_POST['address2'];
    $zip = $_POST['zip'];

    $orderNo = "ORD" . rand(100000,999999);

    $stmt = $conn->prepare("INSERT INTO orders
    (first_name,last_name,phone,email,country,shipping,address1,address2,zip,order_no)
    VALUES (?,?,?,?,?,?,?,?,?,?)");

    $stmt->bind_param(
        "ssssssssss",
        $firstName,
        $lastName,
        $phone,
        $email,
        $country,
        $shipping,
        $address1,
        $address2,
        $zip,
        $orderNo
    );

    if($stmt->execute()){
        header("Location: order_confirmation.php?order_no=".$orderNo);
        exit();
    } else {
        echo "Order Failed!";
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

<!-- ================= CHECKOUT SECTION STARTS HERE ================= -->
<section class="checkout py-5">
  <div class="container">
    <div class="row">

      <!-- BILLING DETAILS -->
      <div class="col-md-7">
        <h2 class="mb-4 text-center checkout-heading">Checkout</h2>


        <h4 class="mb-3">Billing Details</h4>
      <form action="place_order.php" method="POST">
  


          <!-- First & Last Name -->
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>First Name</label>
              <input type="text" id="firstName" class="form-control" placeholder="First name">
            </div>
            <div class="form-group col-md-6">
              <label>Last Name</label>
              <input type="text" id="lastName" class="form-control" placeholder="Last name">
            </div>
          </div>

          <!-- Phone -->
          <div class="form-group">
            <label>Phone</label>
            <input type="tel" id="phone" class="form-control" placeholder="Phone number">
          </div>

          <!-- Email -->
          <div class="form-group">
            <label>Email Address</label>
            <input type="email" id="email" class="form-control" placeholder="Email address">
          </div>

          <!-- Country -->
          <div class="form-group">
            <label>Country</label>
            <select id="country"  class="form-control">
              <option value="" selected disabled>Choose...</option>

              <option>India</option>
              <option>United States</option>
              <option>United Kingdom</option>
              <option>Australia</option>
            </select>
          </div>

          <!-- Choose your option -->
          <div class="form-group">
            <label>Choose Your Option</label>
            <select id="shipping" class="form-control">
              <option selected>Standard Shipping</option>
              <option>Express Shipping</option>
              <option>Next Day Delivery</option>
            </select>
          </div>

          <!-- Address Line 1 -->
          <div class="form-group">
            <label>Address Line 1</label>
            <input type="text" id="address1" class="form-control" placeholder="House number and street name">
          </div>

          <!-- Address Line 2 -->
          <div class="form-group">
            <label>Address Line 2 <small class="text-muted">(Apartment, suite, unit etc) {optional}</small></label>
            <input type="text" id="address2" class="form-control" placeholder="Apartment, suite, unit etc">
          </div>

          <!-- Postcode -->
          <div class="form-group">
            <label>Postcode / Zip</label>
            <input type="text" id="zip" class="form-control" placeholder="Postcode / Zip">
          </div>

        </form>
      </div>

      <!-- ================= RIGHT : ORDER SUMMARY ================= -->
      <div class="col-md-4 rounded">
        <div class="pt-4">

          <h5 class="mb-3">Order summary</h5>

          <ul class="list-group list-group-flush">
            <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-2">
              Product name 1
              <span>x2</span>
              <span>₹25.98</span>
            </li>

            <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-2">
              Product name 2
              <span>x2</span>
              <span>₹25.98</span>
            </li>

            <li class="list-group-item d-flex justify-content-between align-items-center border-top px-0 mb-3">
              <div>
                <strong>Total amount</strong>
                <p class="mb-0">(including VAT)</p>
              </div>
              <span><strong>₹53.98</strong></span>
            </li>
          </ul>

          

        </div>
      </div>

        <!-- PLACE ORDER BUTTON -->
        <button type="button"
        class="btn btn-primary btn-block"
        onclick="showOrderMessage()">
    Place Order
</button>

<script>
function showOrderMessage() {
    alert("🎉 Order Confirmed Successfully!");
}
</script>



      </div>

    </div>
  </div>
</section>
<!-- ================= CHECKOUT SECTION ENDS HERE ================= -->
 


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