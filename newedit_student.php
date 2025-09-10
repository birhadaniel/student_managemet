<?php
require_once 'includes/header.php';
require_once 'includes/db_connection.php';


// Get student ID from query parameter
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch the student details
$result = $conn->query("SELECT * FROM student WHERE id = $id");
$student = $result->fetch_assoc();

if (!$student) {
    echo "<p class='error'>Student not found!</p>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   
        // Sanitize and validate input
        $fullname = $conn->real_escape_string($_POST['fullname']);
        $email = $conn->real_escape_string($_POST['email']);
        $password = (int)$_POST['password'];
        $department = $conn->real_escape_string($_POST['department']);
        $gender = $conn->real_escape_string($_POST['gender']);
        $birthdate = $conn->real_escape_string($_POST['birthdate']);

        $stmt = $conn->query ("UPDATE student SET fullname='$fullname', email='$email', gender='$gender', birthdate='$birthdate', password='$password', department='$department' WHERE id=$id "); 
         
        if($stmt){
            echo "<p class='success'>Student details updated successfully!</p>";
            header("Location:view_student.php");
            exit;
        }else{
            echo "<p class='error'>Error updating student: ". $conn->error. "</p>";
            exit;
        }  
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="assets/css/newstyle.css">
</head>

<body>
    <div class="form-container">
        <div class="student-form-card">
            <h1>Edit Student</h1>
            <form action="" method="POST" class="animated-form">
                <div class="form-group">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select name="gender" id="gender" required>
                        <option value="">Select Gender</option>
                        <option value="M">Male</option>
                        <option value="F">Female</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="birthdate">Date of Birth</label>
                    <input type="date" id="birthdate" name="birthdate" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="department">Department</label>
                    <select name="department" id="department" required>
                        <option value="">Select Department</option>
                        <option value="CS">Computer Science</option>
                        <option value="SE">Software Engineering</option>
                        <option value="IS">Information Science</option>
                        <option value="ME">Mechanical Engineering</option>
                        <option value="EE">Electrical Engineeringent</option>
                    </select>
                </div>

                <button type="submit" class="submit-btn">
                    <span>Update Student</span>
                </button>
            </form>
        </div>
    </div>
</body>

</html>