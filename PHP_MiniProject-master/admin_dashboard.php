
<?php

session_start();

// Check Admin Login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

include "db.php";

// Count total, male and female students
$sql = "SELECT
            COUNT(*) AS total,
            SUM(CASE WHEN LOWER(gender) = 'male' THEN 1 ELSE 0 END) AS male,
            SUM(CASE WHEN LOWER(gender) = 'female' THEN 1 ELSE 0 END) AS female
        FROM students_data";

$result = mysqli_query($conn, $sql);

$totalStudents = 0;
$totalMale = 0;
$totalFemale = 0;

if ($result) {
    $row = mysqli_fetch_assoc($result);

    $totalStudents = $row['total'] ?? 0;
    $totalMale = $row['male'] ?? 0;
    $totalFemale = $row['female'] ?? 0;
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>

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

        /* Left Sidebar */
        .sidebar {
            width: 240px;
            background: #202c45;
            color: white;
            padding: 20px;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar button {
            display: block;
            width: 100%;
            padding: 14px;
            margin-bottom: 12px;
            background: transparent;
            color: white;
            border: none;
            text-align: left;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
        }

        .sidebar button:hover,
        .sidebar button.active {
            background: #344767;
        }

        .sidebar .logout {
            background: #dc3545;
            margin-top: 30px;
        }

        /* Right Content */
        .main-content {
            flex: 1;
            padding: 30px;
            min-width: 0;
        }

        .header {
            background: white;
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 8px;
        }

        .content-section {
            display: none;
        }

        .content-section.active {
            display: block;
        }

        /* Dashboard Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .card h3 {
            color: #555;
            margin-bottom: 15px;
        }

        .card h1 {
            font-size: 32px;
            color: #202c45;
        }

        @media (max-width: 700px) {
            .dashboard {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>

</head>

<body>

<div class="dashboard">

    <!-- LEFT SIDEBAR -->
    <div class="sidebar">

        <h2>Admin Panel</h2>

        <button class="active" onclick="showSection('home', this)">
            Home
        </button>

        <button onclick="showSection('students', this)">
            Students DataTable
        </button>

        <button class="logout" onclick="window.location.href='admin_logout.php'">
            Logout
        </button>

    </div>


    <!-- RIGHT SIDE CONTENT -->
    <div class="main-content">

        <div class="header">

            <h2>Welcome Admin</h2>

            <p>
                <?php echo htmlspecialchars($_SESSION['admin_email']); ?>
            </p>

        </div>


        <!-- HOME SECTION -->
        <div id="home" class="content-section active">

            <h2>Dashboard Overview</h2>

            <div class="cards">

                <div class="card">
                    <h3>Total Students</h3>
                    <h1><?php echo $totalStudents; ?></h1>
                </div>

                <div class="card">
                    <h3>Total Male</h3>
                    <h1><?php echo $totalMale; ?></h1>
                </div>

                <div class="card">
                    <h3>Total Female</h3>
                    <h1><?php echo $totalFemale; ?></h1>
                </div>

            </div>

        </div>


        <!-- STUDENTS DATATABLE SECTION -->
        <div id="students" class="content-section">

            <?php include "students_datatable.php"; ?>

        </div>

    </div>

</div>


<script>

function showSection(sectionId, clickedButton) {

    // Hide all sections
    let sections = document.querySelectorAll(".content-section");

    sections.forEach(function(section) {
        section.classList.remove("active");
    });

    // Show selected section
    document.getElementById(sectionId).classList.add("active");

    // Remove active class from all buttons
    let buttons = document.querySelectorAll(".sidebar button");

    buttons.forEach(function(button) {
        button.classList.remove("active");
    });

    // Highlight clicked button
    clickedButton.classList.add("active");
}

</script>

</body>
</html>

<?php
// Do not call mysqli_close($conn) here.
// PHP automatically closes the connection at the end of this request.
?>
