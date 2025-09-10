<?php
// Include the header and database connection
include 'includes/header/navbar.php';
include 'includes/db_connection.php';

// Initialize search query
$search_query = isset($_GET['query']) ? $conn->real_escape_string($_GET['query']) : '';
$students = [];

if (!empty($search_query)) {
    $result = $conn->query("SELECT * FROM students WHERE name LIKE '%$search_query%' OR class LIKE '%$search_query%'");
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Students</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="container">
        <h1>Search Students</h1>
        <form method="GET" class="search-form">
            <input type="text" name="query" placeholder="Search by name or class"
                value="<?php echo htmlspecialchars($search_query); ?>" required>
            <button type="submit" class="btn">Search</button>
        </form>

        <!-- Display Search Results -->
        <?php if (!empty($search_query)) { ?>
        <h2>Search Results for "<?php echo htmlspecialchars($search_query); ?>"</h2>
        <table border="1" class="students-table">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>Class</th>
            </tr>
            <?php if (count($students) > 0) { ?>
            <?php foreach ($students as $student) { ?>
            <tr>
                <td><?php echo $student['id']; ?></td>
                <td><?php echo $student['name']; ?></td>
                <td><?php echo $student['age']; ?></td>
                <td><?php echo $student['class']; ?></td>
            </tr>
            <?php } ?>
            <?php } else { ?>
            <tr>
                <td colspan="4">No students found.</td>
            </tr>
            <?php } ?>
        </table>
        <?php } ?>
    </div>

    <!-- Include the footer -->
    <?php include 'includes/footer.php'; ?>
</body>

</html>