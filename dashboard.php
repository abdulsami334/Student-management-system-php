<?php 
include "config.php"; 
include "guard.php"; 
?>
<!doctype html>
<html>
<head>

<title>Dashboard</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Custom CSS -->
<link rel="stylesheet" href="assets/style.css">

</head>
<body>

<div class="container page">

    <div class="d-flex justify-content-between align-items-center">
        <h3>
            Welcome 
            <?= htmlspecialchars($_SESSION['user']['name']) ?>
        </h3>

        <a class="btn btn-danger" href="auth/logout.php">
            Logout
        </a>
    </div>

    <hr>

    <a class="btn btn-primary" href="students/index.php">
        Manage Students
    </a>

</div>

</body>
</html>
