<?php

include "db.php";

// Fetch student data
$sql = "SELECT id, name, course,gender, email, password
        FROM students_data
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Student List</title>

    <link rel="stylesheet" href="style.css">

    <style>

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #f2f2f2;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .btn {
            padding: 7px 12px;
            text-decoration: none;
            border-radius: 4px;
            color: white;
            margin-right: 5px;
        }

        .edit-btn {
            background: #007bff;
        }

        .delete-btn {
            background: #dc3545;
        }

        .add-btn {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 4px;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Student List</h1>

    <a href="index.html" class="add-btn">
        Add New Student
    </a>

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Course</th>
            <th>Gender</th>
            <th>Email</th>
            <th>Password</th>
            <th>Actions</th>
        </tr>

        <?php

        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {

        ?>

        <tr>

            <td>
                <?php echo $row['id']; ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['name']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['course']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['gender']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['email']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['password']); ?>
            </td>

            <td>

                <!-- Update -->
                <a
                    href="update_student.php?id=<?php echo $row['id']; ?>"
                    class="btn edit-btn"
                >
                    Edit
                </a>

                <!-- Delete -->
                <a
                    href="delete_student.php?id=<?php echo $row['id']; ?>"
                    class="btn delete-btn"
                    onclick="return confirm('Are you sure you want to delete this student?');"
                >
                    Delete
                </a>

            </td>

        </tr>

        <?php

            }

        } else {

        ?>

        <tr>

            <td colspan="6">
                No students found.
            </td>

        </tr>

        <?php

        }

        ?>

    </table>

</div>

</body>

</html>

<?php

mysqli_close($conn);

?>
