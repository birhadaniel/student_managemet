<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <?php
// Include the header and database connection
     include 'includes/header.php';
     include 'includes/db_connection.php';
    ?>
    <section class="form">
        <div class="student_form">
            <h1>Add New Student</h1>
            <form action="" method="POST">
                <div class="input_row">
                    <label for="">Full Name</label>
                    <input type="text" id="fullname" name="fullname" placeholder="full name" required>
                </div>
                <div class="input_row">
                    <label for="">Email</label>
                    <input type="email" id="email" name="email" placeholder="email" required>
                </div>
                <div class="input_row">
                    <label for="">Gender</label>
                    <select name="sex">
                        <option value="M">Male</option>
                        <option value="F">Female</option>
                    </select>
                </div>
                <div class="input_row">
                    <label for="">birthdata</label>
                    <input type="date" name="birthdata">
                </div>
                <div class="input_row">
                    <label for="">Password</label>
                    <input type="password" name="Password" placeholder="Password">
                </div>
                <div class="input_row">
                    <label for="">Department</label>
                    <select name="depart">
                        <option value="CS">Computer Science</option>
                        <option value="SE">Software Engineering</option>
                        <option value="IS">Information Science</option>
                        <option value="ME">Mechanical Engineering</option>
                        <option value="EE">Electrical Engineering</option>
                    </select>
                </div>
                <!-- <div class="input_row">
                    <label for="">Student Image</label>
                    <input type="file" name="image" placeholder="">
                </div> -->
                <button type="submit" class="btn">Add Student</button>
            </form>
        </div>
    </section>

    <?php
        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Get form data
            $fullname = $conn->real_escape_string($_POST['fullname']);
            $email = $conn->real_escape_string($_POST['email']);
            $password = (int)$_POST['password'];
            $depart = $conn->real_escape_string($_POST['depart']);
            $sex = $conn->real_escape_string($_POST['sex']);
            $birthdata = $conn->real_escape_string($_POST['birthdata']);

            // Insert data into the database
            $sql = "INSERT INTO student (fullname, email, gender, birthdata, password, Department)
                      VALUES ('$fullname', '$email', '$sex', '$birthdata', '$password', '$Department)";

            if ($conn->query($sql) === TRUE) {
                echo "<p class='success'>Student added successfully!</p>";
            } else {
                echo "<p class='error'>Error: " . $conn->error . "</p>";
            }
        }
        ?>
    </div>

</body>

</html>