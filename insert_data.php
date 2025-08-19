<?php
include 'dbcon.php'; // This line includes the database connection file


if(isset($_POST['add_student'])){

    $f_name = $_POST['f_name'];
    $l_name = $_POST['l_name'];
    $age = $_POST['age'];

    if($f_name == "" || empty($f_name)){
        header('location:index.php? message=Please fill the first name');
        // If the first name is empty, redirect to index.php with a message

    } else {
        $query = "INSERT INTO students (first_name, last_name, age) VALUES ('$f_name', '$l_name', '$age')";

        $result = mysqli_query($connection, $query);

        if(!$result){
            die("Query Failed: " .mysqli_error($connection));
        } else {
            header('location:index.php? insert_msg=Student added successfully');
            exit();
            // Redirect to index.php with a success message
        } // If the query is successful, redirect to index.php with a success message
    }



}

?>