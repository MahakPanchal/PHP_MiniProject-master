<?php

include "db.php";

// Check request method
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid Request");
}

// Get form data
$name = $_POST['name'] ?? '';
$course = $_POST['course'] ?? '';
$gender = $_POST['gender'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';


// Validate required fields
// if (empty($name) || empty($course) || empty($email) || empty($password)) {
//     die("All fields are required.");
// }

// SQL query
$sql = "INSERT INTO students_data
        (name, course,gender, email, password)
        VALUES (?, ?, ?, ?, ?)";

// Prepare statement
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

// Bind parameters
mysqli_stmt_bind_param(
    $stmt,
    "sssss",
    $name,
    $course,
    $gender,
    $email,
    $password,
    
);

// Execute query
if (mysqli_stmt_execute($stmt)) {

    // Success message
    echo "<h2 style='color: green;'>Student submitted successfully!</h2>";

    echo "<p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>";
    echo "<p><strong>Course:</strong> " . htmlspecialchars($course) . "</p>";
    echo "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";

    echo "<a href='students_login.html'>student Login</a>";

    echo "<br>";
    // echo "<a href='index.html'>back to home...</a>";

} else {

    // Error message
    echo "<h2 style='color: red;'>Student submission failed!</h2>";

    echo "<p>Error: " . htmlspecialchars(mysqli_stmt_error($stmt)) . "</p>";

}

// Close statement
mysqli_stmt_close($stmt);

// Close database connection
mysqli_close($conn);

?>

