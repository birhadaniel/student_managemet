<?php
require_once 'includes/header.php';
require_once 'includes/db_connection.php';

// Get dashboard statistics
try {
    $result = $conn->query("SELECT 
        COUNT(*) AS total_students,
        SUM(CASE WHEN gender = 'M' THEN 1 ELSE 0 END) AS male_students,
        SUM(CASE WHEN gender = 'F' THEN 1 ELSE 0 END) AS female_students
    FROM student");
    
    $stats = $result->fetch_assoc();
} catch (Exception $e) {
    $stats = [
        'total_students' => 0,
        'male_students' => 0,
        'female_students' => 0
    ];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management Dashboard</title>
    <link rel="stylesheet" href="assets/css/newstyle.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
    body {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Student Management Systems</h1>
            <p>Manage and track student records efficiently</p>
        </div>

        <div class="stats-container">
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3>Total Students</h3>
                <p><?php echo $stats['total_students']; ?></p>
            </div>
            <div class="stat-card">
                <i class="fas fa-male"></i>
                <h3>Male Students</h3>
                <p><?php echo $stats['male_students']; ?></p>
            </div>
            <div class="stat-card">
                <i class="fas fa-female"></i>
                <h3>Female Students</h3>
                <p><?php echo $stats['female_students']; ?></p>
            </div>
        </div>

        <div class="quick-actions">
            <a href="add_student.php" class="action-card">
                <i class="fas fa-user-plus"></i>
                <span>Add New Student</span>
            </a>
            <a href="view_students.php" class="action-card">
                <i class="fas fa-list"></i>
                <span>View All Students</span>
            </a>
            <a href="search_students.php" class="action-card">
                <i class="fas fa-search"></i>
                <span>Search Students</span>
            </a>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>

</html>