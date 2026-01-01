<?php
include "../config.php"; 
include "../guard.php";

if(isset($_POST['save'])){

   $name   = trim($_POST['name']);
   $email  = trim($_POST['email']);
   $course = trim($_POST['course']);

   // Secure Query — Prepared Statement
   $stmt = $conn->prepare(
      "INSERT INTO students (name, email, course) VALUES (?, ?, ?)"
   );

   $stmt->bind_param("sss", $name, $email, $course);

   if($stmt->execute()){
      header("Location: index.php");
      exit;
   } else {
      $msg = "Something went wrong!";
   }
}
?>
<!doctype html>
<html>
<head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/style.css">

<title>Add Student</title>
</head>
<body>

<div class="container page">

<h3>Add New Student</h3>

<?php 
if(isset($msg)) echo "<div class='alert alert-danger'>$msg</div>";
?>

<form method="POST" class="mt-3">

 <input 
   class="form-control mb-3" 
   name="name" 
   placeholder="Student Name"
   required>

 <input 
   class="form-control mb-3" 
   name="email" 
   type="email"
   placeholder="Email"
   required>

 <input 
   class="form-control mb-3" 
   name="course" 
   placeholder="Course Name"
   required>

 <button class="btn btn-primary" type="submit" name="save">
   Save
 </button>

 <a href="index.php" class="btn btn-secondary">
   Cancel
 </a>

</form>

</div>

</body>
</html>
