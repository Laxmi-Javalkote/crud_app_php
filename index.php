<?php include('header.php'); ?>
<?php include('dbcon.php'); ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>ALL STUDENTS</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">ADD STUDENTS</button>
    </div>

    <!-- Display messages -->
    <?php
    if(isset($_GET['message'])){
        echo '<div class="alert alert-warning">'.htmlspecialchars($_GET['message']).'</div>';
    }
    if(isset($_GET['insert_msg'])){
        echo '<div class="alert alert-success">'.htmlspecialchars($_GET['insert_msg']).'</div>';
    }
    if(isset($_GET['update_msg'])){
        echo '<div class="alert alert-success">'.htmlspecialchars($_GET['update_msg']).'</div>';
    }
    ?>

    <!-- Students Table -->
    <table class="table table-hover table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Age</th>
                <th>Update</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM students";
            $result = mysqli_query($connection, $query);
            if(!$result){ die("Query Failed: ".mysqli_error($connection)); }

            while($row = mysqli_fetch_assoc($result)){
            ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['first_name']); ?></td>
                <td><?php echo htmlspecialchars($row['last_name']); ?></td>
                <td><?php echo $row['age']; ?></td>
                <td><a href="update_page_1.php?id=<?php echo $row['id']; ?>" class="btn btn-success">Update</a></td>
                <td>
                    <button class="btn btn-danger delete-btn" data-id="<?php echo $row['id']; ?>">Delete</button>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- Add Students Modal -->
<form action="insert_data.php" method="post">
<div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Students</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
          <div class="mb-3">
            <label>First Name</label>
            <input type="text" name="f_name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Last Name</label>
            <input type="text" name="l_name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Age</label>
            <input type="number" name="age" class="form-control" required>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <input type="submit" class="btn btn-success" name="add_students" value="ADD">
      </div>
    </div>
  </div>
</div>
</form>

<!-- jQuery for AJAX -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Delete Student AJAX -->
<script>
$(document).ready(function(){
    $(".delete-btn").click(function(){
        var studentId = $(this).data("id");
        if(confirm("Are you sure you want to delete this student?")){
            $.ajax({
                url: "delete_ajax.php",
                type: "POST",
                data: { id: studentId },
                success: function(response){
                    alert(response);
                    location.reload();
                },
                error: function(){
                    alert("Error deleting student!");
                }
            });
        }
    });
});
</script>

<?php include('footer.php'); ?>
  