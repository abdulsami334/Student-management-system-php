<?php
include "../config.php";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Secure query (Prepared Statement)
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if($user && password_verify($password,$user['password'])){
        $_SESSION['user'] = $user;
        header("Location: ../dashboard.php");
        exit;
    } else {
        $msg = "Invalid Email or Password!";
    }
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login</title>

<!-- BOOTSTRAP -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- CUSTOM CSS -->
<link rel="stylesheet" href="../assets/style.css">

</head>
<body>

<div class="auth-card">

    <h3 class="title">Login</h3>

    <?php 
    if(isset($msg)){
        echo "<div class='alert alert-danger'>$msg</div>";
    }
    ?>

    <form method="POST">

        <input 
            class="form-control mb-3" 
            name="email" 
            placeholder="Email"
            type="email"
            required
        >

        <input 
            class="form-control mb-3" 
            name="password" 
            placeholder="Password"
            type="password"
            required
        >

        <button 
            class="btn btn-primary w-100" 
            type="submit" 
            name="login">
            Login
        </button>

    </form>

    <p class="small-text mt-3">
        Don’t have an account?
        <a href="signup.php">Create Account</a>
    </p>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
