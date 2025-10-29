<?php
include("dbcon.php");

// Check if form is submitted
if(isset($_POST['add_students'])){

    // Sanitize input
    $fname = mysqli_real_escape_string($connection, $_POST['f_name']);
    $lname = mysqli_real_escape_string($connection, $_POST['l_name']);
    $age = intval($_POST['age']);

    // Validate fields
    if(empty($fname) || empty($lname) || $age <= 0){
        header('Location: index.php?insert_msg=Please fill in all fields correctly');
        exit();
    }

    // Insert into database
    $query = "INSERT INTO students (first_name, last_name, age) VALUES ('$fname','$lname',$age)";
    $result = mysqli_query($connection,$query);

    if(!$result){
        die("Query Failed: " . mysqli_error($connection));
    } else {
        header('Location: index.php?insert_msg=Student added successfully');
        exit();
    }
} else {
    header('Location: index.php');
    exit();
}
?>
