<?php
include('dbcon.php');  // include your DB connection

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prevent SQL injection by sanitizing the ID
    $id = mysqli_real_escape_string($connection, $id);

    // SQL DELETE query
    $query = "DELETE FROM `students` WHERE `id` = $id";

    $result = mysqli_query($connection, $query);

    if (!$result) {
        die("Query Failed: " . mysqli_error($connection));
    } else {
        // Redirect back to index with message
        header("Location: index.php?message=Record+Deleted+Successfully");
        exit();
    }
} else {
    // If no ID is provided
    header("Location: index.php?message=Invalid+Request");
    exit();
}
?>
