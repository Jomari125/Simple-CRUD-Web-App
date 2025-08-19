<?php include 'header.php'; ?>
<?php include 'dbcon.php'; ?>

<div class="box1">

    <h2>
    <!-- Live search box  -->
    <div class="row mb-3">
    <div class="col-md-12">
        <input type="text" id="liveSearch" class="form-control" 
            placeholder="Search Names" 
            autocomplete="off">
    </div>
    
    </h2>
    
</div>

<div class="box2">
    <h2>
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalCenter">ADD STUDENT</button>
    </h2>
</div>



<table id="studentsTable" class="table table-hover table-bordered table-striped">
    <thead>
        <tr>
            <th>First Name</th>
            <th >Last Name</th>
            <th >Age</th>
            <th class="text-center">Actions</th>
            </tr>
        </thead>
        
        <tbody>
        <?php
        $query = "SELECT * FROM students";
        $result = mysqli_query($connection, $query);

        if (!$result) {
            die("Query Failed: " . mysqli_error($connection));
        } else {
            while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td style="width: 200px;"><?php echo htmlspecialchars($row['first_name']); ?></td>
            <td style="width: 200px;"><?php echo htmlspecialchars($row['last_name']); ?></td>
            <td style="width: 150px;"><?php echo htmlspecialchars($row['age']); ?></td>

            <td>
                <!-- View Button -->
                <a href="view.php?id=<?php echo $row['id']; ?>" class="btn btn-info">View</a>
                <!-- Update Button -->
                <button type="button" class="btn btn-success" data-toggle="modal" data-target="#updateModal<?php echo $row['id']; ?>">
                    Update
                </button>
                <!-- Delete Button -->
                <!--<a href="delete_page.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger">Delete</a> "this was for the delete button without the confirmation message "-->
                <a href="#" class="btn btn-outline-danger delete-btn" data-id="<?php echo $row['id']; ?>">Delete</a>
            </td>
        </tr>

        <!-- Update Modal for this student -->
        <form action="update_page_1.php" method="POST">
        <div class="modal fade" id="updateModal<?php echo $row['id']; ?>" aria-labelledby="updateModalTitle<?php echo $row['id']; ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    
    
                        <div class="modal-header">
                            <h5 class="modal-title" id="updateModalTitle<?php echo $row['id']; ?>">Update Student</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span>&times;</span>
                            </button>
                        </div>
                        
                        <div class="modal-body">
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                            <div class="form-group">
                                <label>First Name</label>
                                <input type="text" name="f_name" value="<?php echo htmlspecialchars($row['first_name']); ?>" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" name="l_name" value="<?php echo htmlspecialchars($row['last_name']); ?>" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Age</label>
                                <input type="text" name="age" value="<?php echo htmlspecialchars($row['age']); ?>" class="form-control">
                            </div>
                        </div>
                        
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                            <input type="submit" name="update_student" value="Update Student" class="btn btn-success">
                        </div>
                    </div>
                </div>
            </div>
        </form>
    <?php
    
    }

    
}

        ?>



<!-- Add Modal -->
<form action="insert_data.php" method="POST">
    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Student</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="f_name" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="l_name" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Age</label>
                        <input type="text" name="age" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <input type="submit" name="add_student" value="Add Student" class="btn btn-outline-success">
                </div>
            </div>
        </div>
    </div>
</form>



<?php include 'footer.php'; ?>


<script>
document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function (e) {
        e.preventDefault(); // Stop the default link action

        let studentId = this.getAttribute('data-id'); // Get the ID

        Swal.fire({
            title: 'Are you sure?',
            text: "This student record will be deleted permanently!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect to delete PHP page if confirmed
                window.location.href = "delete_page.php?id=" + studentId;
            }
        });
    });
});
</script>



