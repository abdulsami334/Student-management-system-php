<?php
include "../config.php";
include "../guard.php";

// Check if id exists & is a number
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// Prepared statement (secure delete)
$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
$stmt->bind_param("i", $id);

$stmt->execute();

header("Location: index.php");
exit;
?>
