<?php
session_start();
include 'db.php';

if(isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id,name,password FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows == 1){

        $user = $result->fetch_assoc();

        if(password_verify($password,$user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: index.php");
            exit();
        }
    }

    $error = "Invalid Email or Password";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#4facfe,#00f2fe);
    padding:20px;
}

.login-container{
    width:100%;
    max-width:400px;
    background:#fff;
    padding:40px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    text-align:center;
}

.login-container h2{
    margin-bottom:25px;
    color:#333;
    font-size:32px;
}

.input-box{
    margin-bottom:18px;
}

.input-box input{
    width:100%;
    padding:14px;
    border:1px solid #ddd;
    border-radius:8px;
    font-size:16px;
    outline:none;
    transition:.3s;
}

.input-box input:focus{
    border-color:#4facfe;
    box-shadow:0 0 8px rgba(79,172,254,.3);
}

.login-btn{
    width:100%;
    padding:14px;
    border:none;
    border-radius:8px;
    background:#4facfe;
    color:#fff;
    font-size:16px;
    cursor:pointer;
    transition:.3s;
}

.login-btn:hover{
    background:#008cff;
}

.error-message{
    color:red;
    margin-bottom:15px;
    font-size:14px;
}

.extra-links{
    margin-top:20px;
}

.extra-links a{
    text-decoration:none;
    color:#4facfe;
    font-weight:600;
}

.extra-links a:hover{
    text-decoration:underline;
}

@media(max-width:480px){
    .login-container{
        padding:30px 20px;
    }

    .login-container h2{
        font-size:26px;
    }
}
</style>

</head>
<body>

<div class="login-container">

    <h2>Login</h2>

    <?php if(isset($error)) : ?>
        <div class="error-message">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="input-box">
            <input type="email" name="email" placeholder="Email Address" required>
        </div>

        <div class="input-box">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit" class="login-btn">
            Login
        </button>

    </form>

    <div class="extra-links">
        <p>
            Don't have an account?
            <a href="signup.html">Register</a>
        </p>
    </div>

</div>

</body>
</html>