<?php
// Include the header and database connection
include 'includes/header.php';
include 'includes/db_connection.php';

// Pagination setup
$limit = 10; // Number of records per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // Current page number
$offset = ($page - 1) * $limit; // Calculate offset

// Get the total number of students
$total_students_query = $conn->query("SELECT COUNT(*) AS total FROM student");
$total_students = $total_students_query->fetch_assoc()['total'];
$total_pages = ceil($total_students / $limit); // Total pages

// Fetch students for the current page
$students_query = $conn->query("SELECT * FROM student LIMIT $limit OFFSET $offset");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
    body {
        display: flex;
        flex-direction: column;
    }
    </style>
</head>

<body>
    <div class="container">
        <h1>View Students</h1>

        <!-- Display Students Table -->
        <table border="1" class="students-table">
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Gender</th>
                <th>Birthdata</th>
                <th>Password</th>
                <th>Department</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $students_query->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['fullname']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['gender']; ?></td>
                <td><?php echo $row['birthdata']; ?></td>
                <td><?php echo $row['password']; ?></td>
                <td><?php echo $row['Department']; ?></td>
                <td>
                    <a href="edit_student.php?id=<?php echo $row['id']; ?>"><button class="btn1">Edit</button></a>
                    <a href="delete_student.php?id=<?php echo $row['id']; ?>"><button class="btn2">Delete</button></a>
                </td>
            </tr>
            <?php } ?>
        </table>

        <!-- Pagination Links -->
        <div class="pagination">
            <?php if ($page > 1) { ?>
            <a href="?page=<?php echo $page - 1; ?>" class="btn">Previous</a>
            <?php } ?>

            <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
            <a href="?page=<?php echo $i; ?>" class="btn <?php echo $i == $page ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
            <?php } ?>

            <?php if ($page < $total_pages) { ?>
            <a href="?page=<?php echo $page + 1; ?>" class="btn">Next</a>
            <?php } ?>
        </div>
    </div>

    <!-- Include the footer -->
    <?php include 'includes/footer.php'; ?>
</body>

</html>