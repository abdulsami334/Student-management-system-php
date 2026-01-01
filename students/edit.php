<?php
include "../config.php";
include "../guard.php";

// Validate ID
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// Fetch existing record securely
$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

// If no student found
if(!$data){
    header("Location: index.php");
    exit;
}

// Update data when submitted
if(isset($_POST['update'])){

    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $course = trim($_POST['course']);

    $up = $conn->prepare(
        "UPDATE students SET name=?, email=?, course=? WHERE id=?"
    );
    $up->bind_param("sssi", $name, $email, $course, $id);
    $up->execute();

    header("Location: index.php");
    exit;
}
?>
<!doctype html>
<html>
<head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/style.css">

<title>Edit Student</title>
</head>
<body>

<div class="container page">

<h3>Edit Student</h3>

<form method="POST" class="mt-3">

 <input 
   class="form-control mb-3" 
   name="name" 
   value="<?= htmlspecialchars($data['name']) ?>" 
   required>

 <input 
   class="form-control mb-3" 
   type="email"
   name="email" 
   value="<?= htmlspecialchars($data['email']) ?>" 
   required>

 <input 
   class="form-control mb-3" 
   name="course" 
   value="<?= htmlspecialchars($data['course']) ?>" 
   required>

 <button class="btn btn-warning" type="submit" name="update">
   Update
 </button>

 <a href="index.php" class="btn btn-secondary">
   Cancel
 </a>

</form>

</div>

</body>
</html>
