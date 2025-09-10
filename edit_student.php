<?php
// Include the header and database connection
include 'includes/header.php';
include 'includes/db_connection.php';

// Get student ID from query parameter
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch the student details
$result = $conn->query("SELECT * FROM student WHERE id = $id");
$student = $result->fetch_assoc();

if (!$student) {
    echo "<p class='error'>Student not found!</p>";
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = (int)$_POST['password'];
    $depart = $conn->real_escape_string($_POST['depart']);
    $sex = $conn->real_escape_string($_POST['sex']);
    $birthdata = $conn->real_escape_string($_POST['birthdata']);

    $update_query = "UPDATE student SET fullname='$fullname', email='$email', gender='$sex', birthdata='$birthdata', password='$password', Department='$depart' WHERE id=$id";

    if ($conn->query($update_query)) {
        echo "<p class='success'>Student details updated successfully!</p>";
    } else {
        echo "<p class='error'>Error updating student: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <section class="form">
        <div class="student_form">
            <h1>Edit Student</h1>
            <form action="" method="POST">
                <div class="input_row">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" value="<?php echo $student['fullname']; ?>"
                        required>
                </div>
                <div class="input_row">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo $student['email']; ?>" required>
                </div>
                <div class="input_row">
                    <label for="sex">Gender</label>
                    <select name="sex" value="<?php echo $student['sex']; ?>">
                        <option value="M">Male</option>
                        <option value="F">Female</option>
                    </select>
                </div>
                <div class="input_row">
                    <label for="birthdata">birthdata</label>
                    <input type="date" name="birthdata" value="<?php echo $student['birthdata']; ?>">
                </div>
                <div class="input_row">
                    <label for="password">Password</label>
                    <input type="password" name="Password" value="<?php echo $student['password']; ?>">
                </div>
                <div class="input_row">
                    <label for="depart">Department</label>
                    <select name="depart" value="<?php echo $student['depart']; ?>">
                        <option value="CS">Computer Science</option>
                        <option value="SE">Software Engineering</option>
                        <option value="IS">Information Science</option>
                        <option value="ME">Mechanical Engineering</option>
                        <option value="EE">Electrical Engineering</option>
                    </select>
                </div>
                <button type="submit" class="btn">Update Student</button>
            </form>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>

</html>