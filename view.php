<?php
include 'dbcon.php';
include 'header.php';

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid request.");
}

$id = intval($_GET['id']);

// Fetch student
$query = "SELECT * FROM students WHERE id = $id LIMIT 1";
$result = mysqli_query($connection, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    die("Student not found.");
}

$student = mysqli_fetch_assoc($result);
?>


<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-info text-white">
            <h4>Student Information</h4>
        </div>
        <div class="card-body">
            <p><strong>ID:</strong> <?php echo htmlspecialchars($student['id']); ?></p>
            <p><strong>First Name:</strong> <?php echo htmlspecialchars($student['first_name']); ?></p>
            <p><strong>Last Name:</strong> <?php echo htmlspecialchars($student['last_name']); ?></p>
            <p><strong>Age:</strong> <?php echo htmlspecialchars($student['age']); ?></p>
        </div>
        <div class="card-footer">
            <a href="index.php" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>

