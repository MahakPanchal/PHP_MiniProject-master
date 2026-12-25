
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
// FETCH STUDENT DATA (INCLUDING GENDER)
// ==========================================

$sql = "SELECT id, name, course, email, gender
        FROM students_data
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

// ==========================================
// BIND STUDENT ID
// ==========================================

mysqli_stmt_bind_param($stmt, "i", $student_id);

// ==========================================
// EXECUTE QUERY
// ==========================================

if (!mysqli_stmt_execute($stmt)) {
    die("Execute failed: " . mysqli_stmt_error($stmt));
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
// GET STUDENT INFORMATION
// ==========================================

$student = mysqli_fetch_assoc($result);

// Generate first letter for profile avatar
$initial = strtoupper(substr($student['name'], 0, 1));

// ==========================================
// CLOSE CONNECTION
// ==========================================

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Profile</title>

    <link rel="stylesheet" href="./css/style.css">

</head>

<body>

    <!-- HEADER -->

    <header class="header">

        <div class="header-content">

            <div class="logo">
                <h2>Student Portal</h2>
                <p>Welcome to your dashboard</p>
            </div>

            <div class="clock-section">

                <span class="clock-label">Current Date & Time</span>

                <h3 id="digitalClock">00:00:00</h3>

            </div>

        </div>

    </header>


    <!-- NAVBAR -->

    <nav class="navbar">

        <div class="nav-content">

            <div class="nav-links">

                <!-- <a href="index.html">Home</a> -->

                <a style='color:rgb(0, 220, 99);' href="student_profile.php" class="active">
                    My Profile
                </a>

            </div>

            <a href="student_logout.php" class="logout-btn">
                Logout
            </a>

        </div>

    </nav>


    <!-- MAIN CONTAINER -->

    <main class="container">

        <div class="page-heading">

            <div>
                <h1>Student Profile</h1>

                <p>
                    View your personal and academic information.
                </p>
            </div>

            <span class="status-badge">
                ● Active Student
            </span>

        </div>


        <!-- PROFILE CARD -->

        <section class="profile-card">

            <div class="profile-top">

                <div class="profile-avatar">

                    <?php
                    echo htmlspecialchars($initial);
                    ?>

                </div>

                <div class="profile-heading">

                    <h2>
                        <?php
                        echo htmlspecialchars($student['name']);
                        ?>
                    </h2>

                    <p>Student Account</p>

                </div>

            </div>


            <div class="profile-divider"></div>


            <!-- STUDENT INFORMATION -->

            <div class="information-heading">

                <h3>Personal Information</h3>

                <p>Your registered student details</p>

            </div>


            <div class="information-grid">

                <!-- STUDENT ID -->

                <div class="info-box">

                    <span class="info-icon">🆔</span>

                    <div>
                        <label>Student ID</label>

                        <p>
                            <?php
                            echo htmlspecialchars((string)$student['id']);
                            ?>
                        </p>
                    </div>

                </div>


                <!-- FULL NAME -->

                <div class="info-box">

                    <span class="info-icon">👤</span>

                    <div>
                        <label>Full Name</label>

                        <p>
                            <?php
                            echo htmlspecialchars($student['name']);
                            ?>
                        </p>
                    </div>

                </div>


                <!-- GENDER -->

                <div class="info-box">

                    <span class="info-icon">⚧</span>

                    <div>
                        <label>Gender</label>

                        <p>
                            <?php
                            echo htmlspecialchars($student['gender'] ?? 'Not Available');
                            ?>
                        </p>
                    </div>

                </div>


                <!-- COURSE -->

                <div class="info-box">

                    <span class="info-icon">🎓</span>

                    <div>
                        <label>Course</label>

                        <p>
                            <?php
                            echo htmlspecialchars($student['course']);
                            ?>
                        </p>
                    </div>

                </div>


                <!-- EMAIL -->

                <div class="info-box">

                    <span class="info-icon">📧</span>

                    <div>
                        <label>Email Address</label>

                        <p>
                            <?php
                            echo htmlspecialchars($student['email']);
                            ?>
                        </p>
                    </div>

                </div>

            </div>


            <div class="profile-footer">

                <p>
                    Your information is retrieved from the student database.
                </p>

                <a href="student_logout.php" class="profile-logout">
                    Logout from Account
                </a>

            </div>

        </section>

    </main>


    <!-- FOOTER -->

    <footer class="footer">

        <div class="footer-content">

            <h3>Student Portal</h3>

            <p>
                Student Dashboard | Profile Management
            </p>

            <p class="copyright">
                &copy; <?php echo date("Y"); ?> Student Portal.
                All Rights Reserved.
            </p>

        </div>

    </footer>


    <!-- DIGITAL CLOCK JAVASCRIPT -->

    <script>

        function updateDigitalClock() {

            let currentDate = new Date();

            let time = currentDate.toLocaleTimeString('en-IN', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            });

            let date = currentDate.toLocaleDateString('en-IN', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });

            document.getElementById("digitalClock").innerHTML =
                time + " | " + date;

        }

        // Display clock immediately
        updateDigitalClock();

        // Update every second
        setInterval(updateDigitalClock, 1000);

    </script>

</body>

</html>
