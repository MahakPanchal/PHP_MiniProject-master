
<?php

session_start();

// Check Admin Login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

include "db.php";

$message = "";
$messageType = "";

// Check Student ID
if (!isset($_GET['id']) && !isset($_POST['id'])) {
    die("Student ID is missing.");
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : (int)$_GET['id'];

if ($id <= 0) {
    die("Invalid Student ID.");
}


// =====================================
// UPDATE STUDENT
// =====================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name']);
    $course = trim($_POST['course']);
    $gender = trim($_POST['gender']);
    $email = trim($_POST['email']);
    $password = $_POST['password'] ?? '';

    // Fetch existing password
    $checkSql = "SELECT password FROM students_data WHERE id = ?";
    $checkStmt = mysqli_prepare($conn, $checkSql);

    if (!$checkStmt) {
        die("Prepare failed: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($checkStmt, "i", $id);
    mysqli_stmt_execute($checkStmt);

    $checkResult = mysqli_stmt_get_result($checkStmt);
    $existingStudent = mysqli_fetch_assoc($checkResult);

    mysqli_stmt_close($checkStmt);

    if (!$existingStudent) {
        die("Student not found.");
    }

    // Keep existing password if blank
    if ($password === '') {
        $password = $existingStudent['password'];
    }

    // Update query
    $sql = "UPDATE students_data
            SET name = ?, course = ?, gender = ?, email = ?, password = ?
            WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Prepare failed: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssssi",
        $name,
        $course,
        $gender,
        $email,
        $password,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {

        $message = "Student updated successfully!";
        $messageType = "success";

    } else {

        $message = "Update failed: " . mysqli_stmt_error($stmt);
        $messageType = "error";

    }

    mysqli_stmt_close($stmt);
}


// =====================================
// FETCH STUDENT DETAILS
// =====================================

$sql = "SELECT id, name, course, gender, email
        FROM students_data
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    die("Student not found.");
}

$row = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Update Student | Admin Dashboard</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        /* LEFT SIDEBAR */

        .sidebar {
            width: 240px;
            background: #202c45;
            color: white;
            padding: 20px;
            flex-shrink: 0;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            width: 100%;
            padding: 14px;
            margin-bottom: 12px;
            background: transparent;
            color: white;
            text-decoration: none;
            font-size: 16px;
            border-radius: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #344767;
        }

        .sidebar .logout {
            background: #dc3545;
            margin-top: 30px;
        }

        /* RIGHT CONTENT */

        .main-content {
            flex: 1;
            padding: 30px;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */

        .header {
            background: white;
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 8px;
        }

        .header h2 {
            margin-bottom: 8px;
            color: #202c45;
        }

        .header p {
            color: #666;
        }

        /* UPDATE FORM */

        .content-section {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            max-width: 850px;
            width: 100%;
        }

        .content-section h2 {
            color: #202c45;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #444;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #007bff;
        }

        .help-text {
            display: block;
            margin-top: 6px;
            color: #777;
            font-size: 13px;
        }

        /* BUTTONS */

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 15px;
        }

        .btn-update {
            background: #007bff;
            color: white;
        }

        .btn-cancel {
            background: #6c757d;
            color: white;
        }

        .btn:hover {
            opacity: 0.9;
        }

        /* SUCCESS / ERROR MESSAGE */

        .message {
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .success {
            background: #d4edda;
            color: #155724;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
        }

        /* FOOTER */

        .footer {
            margin-top: auto;
            padding: 20px;
            text-align: center;
            color: #777;
        }

        /* RESPONSIVE */

        @media (max-width: 700px) {

            .dashboard {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .main-content {
                padding: 15px;
            }

            .buttons {
                flex-direction: column;
            }

            .btn {
                text-align: center;
            }

        }

    </style>

</head>

<body>

<div class="dashboard">

    <!-- ================================= -->
    <!-- LEFT SIDEBAR -->
    <!-- ================================= -->

    <div class="sidebar">

        <h2>Admin Panel</h2>

        <a href="admin_dashboard.php">
            Home
        </a>

        <a href="admin_dashboard.php#students" class="active">
            Students DataTable
        </a>

        <a href="admin_logout.php" class="logout">
            Logout
        </a>

    </div>


    <!-- ================================= -->
    <!-- RIGHT MAIN CONTENT -->
    <!-- ================================= -->

    <div class="main-content">

        <!-- HEADER -->

        <div class="header">

            <h2>Welcome Admin</h2>

            <p>
                <?php echo htmlspecialchars($_SESSION['admin_email']); ?>
            </p>

        </div>


        <!-- UPDATE STUDENT FORM -->

        <div class="content-section">

            <h2>Update Student Details</h2>


            <!-- SUCCESS / ERROR MESSAGE -->

            <?php if ($message !== "") { ?>

                <div class="message <?php echo $messageType; ?>">

                    <?php echo htmlspecialchars($message); ?>

                </div>

            <?php } ?>


            <form method="POST"
                  action="update_student.php?id=<?php echo (int)$row['id']; ?>">

                <!-- STUDENT ID -->

                <input
                    type="hidden"
                    name="id"
                    value="<?php echo htmlspecialchars((string)$row['id']); ?>"
                >


                <!-- NAME -->

                <div class="form-group">

                    <label>Student Name</label>

                    <input
                        type="text"
                        name="name"
                        value="<?php echo htmlspecialchars($row['name']); ?>"
                        required
                    >

                </div>


                <!-- COURSE -->

                <div class="form-group">

                    <label>Course</label>

                    <input
                        type="text"
                        name="course"
                        value="<?php echo htmlspecialchars($row['course']); ?>"
                        required
                    >

                </div>


                <!-- GENDER -->

                <div class="form-group">

                    <label>Gender</label>

                    <select name="gender" required>

                        <option value="Male"
                            <?php echo ($row['gender'] === 'Male') ? 'selected' : ''; ?>>
                            Male
                        </option>

                        <option value="Female"
                            <?php echo ($row['gender'] === 'Female') ? 'selected' : ''; ?>>
                            Female
                        </option>

                        <option value="Other"
                            <?php echo ($row['gender'] === 'Other') ? 'selected' : ''; ?>>
                            Other
                        </option>

                    </select>

                </div>


                <!-- EMAIL -->

                <div class="form-group">

                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        value="<?php echo htmlspecialchars($row['email']); ?>"
                        required
                    >

                </div>


                <!-- PASSWORD -->

                <div class="form-group">

                    <label>New Password</label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Enter new password"
                    >

                    <span class="help-text">
                        Leave blank to keep the existing password.
                    </span>

                </div>


                <!-- BUTTONS -->

                <div class="buttons">

                    <button type="submit" class="btn btn-update">
                        Update Student
                    </button>

                    <a href="admin_dashboard.php"
                       class="btn btn-cancel">
                        Back to Dashboard
                    </a>

                </div>

            </form>

        </div>


        <!-- FOOTER -->

        <div class="footer">

            <p>
                &copy; <?php echo date("Y"); ?>
                Student Management System | Admin Panel
            </p>

        </div>

    </div>

</div>

</body>
</html>
