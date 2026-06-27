<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstName = $_POST['firstName'];
    $lastName  = $_POST['lastName'];
    $phone     = $_POST['phone'];
    $email     = $_POST['email'];
    $country   = $_POST['country'];
    $shipping  = $_POST['shipping'];
    $address1  = $_POST['address1'];
    $address2  = $_POST['address2'];
    $zip       = $_POST['zip'];

    $orderNo = "ORD" . rand(100000,999999);

    $stmt = $conn->prepare("
        INSERT INTO orders
        (first_name,last_name,phone,email,country,shipping,address1,address2,zip,order_no)
        VALUES (?,?,?,?,?,?,?,?,?,?)
    ");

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

        echo "
        <script>
            alert('✅ Order Confirmed!');
            window.location.href='order_confirmation.php?order_no=$orderNo';
        </script>
        ";
        exit();

    } else {

        echo "
        <script>
            alert('❌ Order Failed!');
            window.history.back();
        </script>
        ";
    }
}
?>