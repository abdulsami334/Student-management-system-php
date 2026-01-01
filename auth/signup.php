<?php
include "../config.php";

if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Hash password
    $hashed = password_hash($password, PASSWORD_BCRYPT);

    // Secure Insert – Prepared Statement
    $stmt = $conn->prepare(
        "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $name, $email, $hashed);

    if($stmt->execute()){
      header("Location: login.php");   // ✔ Correct Redirect
      exit;
    } else {
      if ($stmt->errno === 1062) {
        $msg = "Email already registered.";
      } else {
        $msg = "Registration failed. Please try again later.";
        error_log("Signup DB error ({$stmt->errno}): {$stmt->error}");
      }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Signup</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/style.css">

</head>
<body>

<div class="auth-card">

<h3 class="title">Create Account</h3>

<?php 
if(isset($msg)){
  echo "<div class='alert alert-danger'>".htmlspecialchars($msg)."</div>";
}
?>

<form method="POST">

 <input 
   class="form-control mb-3" 
   name="name" 
   placeholder="Full Name"
   required>

 <input 
   class="form-control mb-3" 
   name="email" 
   type="email"
   placeholder="Email"
   required>

 <input 
   class="form-control mb-3" 
   type="password" 
   name="password" 
   placeholder="Password"
   required>

 <button class="btn btn-primary w-100" type="submit" name="register">
   Signup
 </button>

</form>

<p class="small-text mt-3">
Already have an account?
<a href="login.php">Login</a>
</p>

</div>

</body>
</html>
