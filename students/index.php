<?php
include "../config.php";
include "../guard.php";

// Fetch all students
$result = $conn->query("SELECT * FROM students ORDER BY id DESC");
?>
<!doctype html>
<html>
<head>

<title>Students List</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/style.css">

</head>
<body>

<div class="container page">

    <div class="d-flex justify-content-between align-items-center">
        <h3>Students</h3>
        <a class="btn btn-success" href="create.php">+ Add Student</a>
    </div>

    <hr>

    <?php if($result->num_rows > 0){ ?>

    <table class="table table-bordered table-hover">
        <thead>
        <tr>
            <th width="5%">ID</th>
            <th width="25%">Name</th>
            <th width="25%">Email</th>
            <th width="20%">Course</th>
            <th width="25%">Action</th>
        </tr>
        </thead>

        <tbody>
        <?php while($r = $result->fetch_assoc()){ ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['name']) ?></td>
            <td><?= htmlspecialchars($r['email']) ?></td>
            <td><?= htmlspecialchars($r['course']) ?></td>

            <td>
                <a 
                  href="edit.php?id=<?= $r['id'] ?>" 
                  class="btn btn-warning btn-sm">
                  Edit
                </a>

                <a 
                  href="delete.php?id=<?= $r['id'] ?>" 
                  class="btn btn-danger btn-sm"
                  onclick="return confirm('Are you sure you want to delete this record?');">
                  Delete
                </a>
            </td>
        </tr>
        <?php } ?>
        </tbody>

    </table>

    <?php } else { ?>

        <div class="alert alert-info">
            No students found. Click <b>Add Student</b> to create one.
        </div>

    <?php } ?>

</div>

</body>
</html>
