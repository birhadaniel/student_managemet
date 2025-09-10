<?php
// Include the database connection
include 'includes/db_connection.php';

// Get student ID from query parameter
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Delete the student record
if ($id > 0) {
    $delete_query = "DELETE FROM students WHERE id = $id";

    if ($conn->query($delete_query)) {
        header("Location: view_students.php?message=Student deleted successfully!");
    } else {
        echo "<p class='error'>Error deleting student: " . $conn->error . "</p>";
    }
} else {
    echo "<p class='error'>Invalid student ID!</p>";
}
?>