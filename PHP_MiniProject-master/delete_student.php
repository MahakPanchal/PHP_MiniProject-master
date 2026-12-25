<?php

include "db.php";

// Check student ID
if (!isset($_GET['id'])) {
    die("Student ID is missing.");
}

$id = $_GET['id'];

// Delete query
$sql = "DELETE FROM students_data
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

// Bind ID
mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

// Execute delete
if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) > 0) {

        echo "<h2 style='color: green;'>Student deleted successfully!</h2>";

    } else {

        echo "<h2 style='color: orange;'>Student not found.</h2>";
    }

} else {

    echo "<h2 style='color: red;'>Delete failed!</h2>";

    echo "<p>Error: "
        . htmlspecialchars(mysqli_stmt_error($stmt))
        . "</p>";
}

echo "<br>";

echo "<a href='students_datatable.php'>Back to Student List</a>";

mysqli_stmt_close($stmt);

mysqli_close($conn);

?>

