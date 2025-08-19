<?php

define("HOSTNAME", "localhost");
define("USERNAME", "root");
define("PASSWORD", "");
define("DATABASE", "sample_crud");


$connection = mysqli_connect(HOSTNAME, USERNAME, PASSWORD, DATABASE);


// $servername = "localhost";
// $username = "root";
// $password = "";
// $dbname = "crud_app";

// Create connection
// $conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
 if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
 } else {
    
 }  