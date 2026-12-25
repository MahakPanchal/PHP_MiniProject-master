```php
<?php

// ==========================================
// START SESSION
// ==========================================

session_start();

include "db.php";


// ==========================================
// CHECK REQUEST
// ==========================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    die("Invalid Request");

}


// ==========================================
// GET LOGIN DATA
// ==========================================

$email = $_POST['email'] ?? '';

$password = $_POST['password'] ?? '';


// ==========================================
// VALIDATE
// ==========================================

if (
    empty($email) ||
    empty($password)
) {

    die("
        <h2 style='color:red;'>
            Login Failed
        </h2>

        <p>
            Email and password are required.
        </p>

        <a href='students_login.html'>
            Back to Login
        </a>
    ");

}


// ==========================================
// FIND STUDENT BY EMAIL
// ==========================================

$sql = "SELECT id, name, course, email, password
        FROM students_data
        WHERE email = ?";

$stmt = mysqli_prepare(
    $conn,
    $sql
);


if (!$stmt) {

    die(
        "Prepare failed: "
        . mysqli_error($conn)
    );

}


// ==========================================
// BIND EMAIL
// ==========================================

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $email
);


// ==========================================
// EXECUTE
// ==========================================

mysqli_stmt_execute($stmt);


// ==========================================
// GET RESULT
// ==========================================

$result = mysqli_stmt_get_result($stmt);


// ==========================================
// CHECK EMAIL
// ==========================================

if (mysqli_num_rows($result) === 0) {

    mysqli_stmt_close($stmt);

    mysqli_close($conn);

    die("
        <h2 style='color:red;'>
            Login Failed
        </h2>

        <p>
            Email does not exist.
        </p>

        <a href='students_login.html'>
            Try Again
        </a>
    ");

}


// ==========================================
// GET STUDENT
// ==========================================

$student = mysqli_fetch_assoc($result);


// ==========================================
// CHECK PASSWORD
// ==========================================
//
// If your database contains plain-text
// passwords, use this comparison.
//
// For production applications,
// use password_hash() and password_verify().
//

if ($password !== $student['password']) {

    mysqli_stmt_close($stmt);

    mysqli_close($conn);

    die("
        <h2 style='color:red;'>
            Login Failed
        </h2>

        <p>
            Incorrect password.
        </p>

        <a href='students_login.html'>
            Try Again
        </a>
    ");

}


// ==========================================
// LOGIN SUCCESS
// ==========================================

// Create a new session ID
session_regenerate_id(true);


// Store student ID in session
$_SESSION['student_id'] = $student['id'];


// ==========================================
// CLOSE
// ==========================================

mysqli_stmt_close($stmt);

mysqli_close($conn);


// ==========================================
// REDIRECT TO PROFILE
// ==========================================

header("Location: students_profile.php");

exit;

?>
```
