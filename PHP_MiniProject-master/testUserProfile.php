<?php

session_start();

include "db.php";


// ==========================================
// CHECK LOGIN SESSION
// ==========================================

if (!isset($_SESSION['student_id'])) {

    header("Location: students_login.html");

    exit;

}

// ==========================================
// GET STUDENT ID FROM SESSION
// ==========================================

$student_id = $_SESSION['student_id'];


// ==========================================
// FETCH STUDENT DATA
// ==========================================

$sql = "SELECT id, name, course, email
        FROM students_data
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);


if (!$stmt) {

    die(
        "Prepare failed: "
        . mysqli_error($conn)
    );

}


// ==========================================
// BIND STUDENT ID
// ==========================================

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $student_id
);


// ==========================================
// EXECUTE
// ==========================================

if (!mysqli_stmt_execute($stmt)) {

    die(
        "Execute failed: "
        . mysqli_stmt_error($stmt)
    );

}


// ==========================================
// GET RESULT
// ==========================================

$result = mysqli_stmt_get_result($stmt);


// ==========================================
// CHECK STUDENT
// ==========================================

if (mysqli_num_rows($result) === 0) {

    mysqli_stmt_close($stmt);

    mysqli_close($conn);

    $_SESSION = array();

    session_destroy();

    header("Location: students_login.html");

    exit;

}


// ==========================================
// GET STUDENT
// ==========================================

$student = mysqli_fetch_assoc($result);


// ==========================================
// CLOSE
// ==========================================

mysqli_stmt_close($stmt);

mysqli_close($conn);

?>

<!DOCTYPE html>

<html>

<head>

    <title>Student Profile</title>

    <link
        rel="stylesheet"
        href="./css/style.css"
    >

    <!-- <style>

        .profile {

            margin-top: 20px;

            padding: 25px;

            border: 1px solid #ccc;

            border-radius: 8px;

        }

        .profile p {

            font-size: 18px;

            margin: 15px 0;

        }

        .btn {

            display: inline-block;

            margin-top: 20px;

            margin-right: 10px;

            padding: 10px 15px;

            color: white;

            text-decoration: none;

            border-radius: 5px;

        }

        .home {

            background: #007bff;

        }

        .logout {

            background: #dc3545;

        }

    </style> -->

</head>

<body>

<div class="container">

    <h1>Student Profile</h1>


    <div class="profile">

        <p>

            <strong>Name:</strong>

            <?php

            echo htmlspecialchars(
                $student['name']
            );

            ?>

        </p>


        <p>

            <strong>Course:</strong>

            <?php

            echo htmlspecialchars(
                $student['course']
            );

            ?>

        </p>


        <p>

            <strong>Email:</strong>

            <?php

            echo htmlspecialchars(
                $student['email']
            );

            ?>

        </p>

    </div>


    <!-- <a
        href="index.html"
        class="btn home"
    >
        Home
    </a> -->


    <a
        href="student_logout.php"
        class="btn logout"
    >
        Logout
    </a>

</div>

</body>

</html>

