<?php
$orderNo = $_GET['order_no'] ?? 'N/A';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Confirmation | E-Commerce</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<section class="order_confirmation py-5 my-5">
  <div class="container">
    <div class="text-center">

      <h1>Order Confirmation</h1>

      <h2 class="mt-4">Thank You For Your Purchase!</h2>

      <h5 class="mt-3">
        Order Number:
        <strong><?php echo htmlspecialchars($orderNo); ?></strong>
      </h5>

      <h5 class="mt-3">
        Status:
        <span class="badge badge-warning">Pending</span>
      </h5>

      <a href="index.php" class="btn btn-primary mt-4">
        Return to Home
      </a>

    </div>
  </div>
</section>

</body>
</html>