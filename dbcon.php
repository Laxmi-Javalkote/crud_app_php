<?php

define("HOSTNAME", "localhost");
define("USERNAME", "root");
define("PASSWORD", "");
define("DATABASE", "crud_operation");
define("PORT", 3308); // Remove quotes to make it an integer

// Create connection
$connection = mysqli_connect(HOSTNAME, USERNAME, PASSWORD, DATABASE, PORT);

// Check connection
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}



?>
