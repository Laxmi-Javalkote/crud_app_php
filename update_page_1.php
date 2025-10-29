<?php 
include('header.php'); 
include('dbcon.php'); 

// --- STEP 1: Get student ID safely from URL ---
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // --- STEP 2: Fetch student record for the given ID ---
    $query = "SELECT * FROM students WHERE id = $id";
    $result = mysqli_query($connection, $query);

    if (!$result) {
        die("Query Failed: " . mysqli_error($connection));
    }

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        die("No student found with ID $id");
    }
} else {
    die("Invalid or missing student ID.");
}

// --- STEP 3: If form is submitted, update the student record ---
if (isset($_POST['update_students'])) {
    // Escape user input to prevent SQL injection
    $fname = mysqli_real_escape_string($connection, $_POST['f_name']);
    $lname = mysqli_real_escape_string($connection, $_POST['l_name']);
    $age = intval($_POST['age']);

    $query = "UPDATE students 
              SET first_name = '$fname', last_name = '$lname', age = $age 
              WHERE id = $id";

    $result = mysqli_query($connection, $query);

    if (!$result) {
        die("Update Failed: " . mysqli_error($connection));
    } else {
        // Redirect back to main page with a success message
        header('Location: index.php?update_msg=You have successfully updated the data.');
        exit();
    }
}
?>

<!-- STEP 4: Update Form -->
<div class="container mt-4">
    <h2>Update Student</h2>
    <form method="POST" action="update_page_1.php?id=<?php echo $id; ?>">
        <div class="form-group mb-3">
            <label for="f_name">First Name</label>
            <input type="text" name="f_name" class="form-control" 
                   value="<?php echo htmlspecialchars($row['first_name']); ?>" required>
        </div>

        <div class="form-group mb-3">
            <label for="l_name">Last Name</label>
            <input type="text" name="l_name" class="form-control" 
                   value="<?php echo htmlspecialchars($row['last_name']); ?>" required>
        </div>

        <div class="form-group mb-3">
            <label for="age">Age</label>
            <input type="number" name="age" class="form-control" 
                   value="<?php echo htmlspecialchars($row['age']); ?>" required>
        </div>

        <input type="submit" class="btn btn-success" name="update_students" value="UPDATE">
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include('footer.php'); ?>
