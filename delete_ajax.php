<?php
include('dbcon.php');

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);  // convert to integer for safety

    $query = "DELETE FROM `students` WHERE `id` = $id";
    $result = mysqli_query($connection, $query);

    if ($result) {
        echo "success";
    } else {
        echo "error";
    }
}
?>
