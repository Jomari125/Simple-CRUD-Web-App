<?php
include 'dbcon.php';

if (isset($_POST['update_student'])) {
    $id       = $_POST['id'];
    $f_name   = trim($_POST['f_name']);
    $l_name   = trim($_POST['l_name']);
    $age      = trim($_POST['age']);

    // Basic validation
    if ($f_name == "" || $l_name == "" || $age == "") {
        header("Location: index.php?message=" . urlencode("All fields are required."));
        exit();
    }

    // Prevent SQL injection (for safety purposes)
    $f_name = mysqli_real_escape_string($connection, $f_name);
    $l_name = mysqli_real_escape_string($connection, $l_name);
    $age    = mysqli_real_escape_string($connection, $age);

    // Update query
    $query = "UPDATE students 
              SET first_name = '$f_name', last_name = '$l_name', age = '$age' 
              WHERE id = $id";

    $result = mysqli_query($connection, $query);

    if (!$result) {
        die("Query Failed: " . mysqli_error($connection));
    } else {
              // Redirect with a flag to trigger SweetAlert2
              header("Location: index.php?update_success=1");
    }
} else {
    // If accessed without form submission
    header("Location: index.php");
    exit();
}
?>
