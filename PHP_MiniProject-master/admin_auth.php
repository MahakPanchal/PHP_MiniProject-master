
<?php

session_start();

include "db.php";

// Check POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: admin_login.html");
    exit();

}

// Get login data
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validate
if (empty($email) || empty($password)) {

    die("Email and Password are required!");

}

// Fetch admin details
$sql = "SELECT adminid, email, password
        FROM admin
        WHERE email = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("SQL Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $email);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

// Check admin email
if ($row = mysqli_fetch_assoc($result)) {

    // Check password (plain-text database)
    if ($password === $row['password']) {

        // Regenerate session ID
        session_regenerate_id(true);

        // Store admin session
        $_SESSION['admin_id'] = $row['adminid'];

        $_SESSION['admin_email'] = $row['email'];

        // Close database
        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        // Redirect to Student DataTable
        header("Location: admin_dashboard.php");
        exit();

    } else {

        echo "Invalid Password!";

    }

} else {

    echo "Admin Account Not Found!";

}

mysqli_stmt_close($stmt);

mysqli_close($conn);

?>
