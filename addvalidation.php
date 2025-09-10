<?php
session_start();
require_once 'includes/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];
    
    // Validate and sanitize inputs
    $fullname = filter_input(INPUT_POST, 'fullname', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $gender = filter_input(INPUT_POST, 'sex', FILTER_SANITIZE_STRING);
    $birthdate = filter_input(INPUT_POST, 'birthdata', FILTER_SANITIZE_STRING);
    $password = $_POST['Password'];
    $department = filter_input(INPUT_POST, 'depart', FILTER_SANITIZE_STRING);

    // Validate Full Name
    if (empty($fullname) || strlen($fullname) < 3) {
        $errors[] = "Full name must be at least 3 characters long";
    }

    // Validate Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM students WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $errors[] = "Email already exists";
    }

    // Validate Password
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long";
    }

    // Validate Birth Date
    $birthdate_timestamp = strtotime($birthdate);
    $min_age = strtotime('-25 years');
    $max_age = strtotime('-15 years');
    if ($birthdate_timestamp > $min_age || $birthdate_timestamp < $max_age) {
        $errors[] = "Age must be between 15 and 25 years";
    }

    // Image Upload Validation
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (!in_array(strtolower($filetype), $allowed)) {
            $errors[] = "Only JPG, JPEG, PNG & GIF files are allowed";
        }

        $maxsize = 5 * 1024 * 1024; // 5MB
        if ($_FILES['image']['size'] > $maxsize) {
            $errors[] = "File size must be less than 5MB";
        }
    } else {
        $errors[] = "Please select an image";
    }

    // If no errors, proceed with registration
    if (empty($errors)) {
        // Handle image upload
        $target_dir = "uploads/";
        $target_file = $target_dir . time() . '_' . basename($_FILES["image"]["name"]);
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert into database
            $stmt = $conn->prepare("INSERT INTO students (fullname, email, gender, birthdate, password, department, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $fullname, $email, $gender, $birthdate, $hashed_password, $department, $target_file);
            
            if ($stmt->execute()) {
                $_SESSION['success'] = "Student registered successfully!";
                header("Location: students.php");
                exit();
            } else {
                $errors[] = "Registration failed: " . $conn->error;
            }
        } else {
            $errors[] = "Failed to upload image";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="assets/css/add.css">
    <style>
    .error {
        color: #ff0000;
        font-size: 14px;
        margin-top: 5px;
    }

    .success {
        color: #008000;
        font-size: 14px;
        margin-top: 5px;
    }

    .error-input {
        border: 1px solid #ff0000 !important;
    }
    </style>
</head>

<body>
    <section class="form">
        <div class="registe_form">
            <h1>Add New Student</h1>

            <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST"
                enctype="multipart/form-data" id="registrationForm" onsubmit="return validateForm()">
                <div class="input_row">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" placeholder="Full Name"
                        value="<?php echo isset($fullname) ? htmlspecialchars($fullname) : ''; ?>">
                    <span class="error" id="fullname-error"></span>
                </div>

                <div class="input_row">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Email"
                        value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                    <span class="error" id="email-error"></span>
                </div>

                <div class="input_row">
                    <label for="sex">Gender</label>
                    <select id="sex" name="sex">
                        <option value="M">Male</option>
                        <option value="F">Female</option>
                    </select>
                </div>

                <div class="input_row">
                    <label for="birthdata">Birth Date</label>
                    <input type="date" id="birthdata" name="birthdata"
                        value="<?php echo isset($birthdate) ? htmlspecialchars($birthdate) : ''; ?>">
                    <span class="error" id="birthdate-error"></span>
                </div>

                <div class="input_row">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="Password" placeholder="Password">
                    <span class="error" id="password-error"></span>
                </div>

                <div class="input_row">
                    <label for="depart">Department</label>
                    <select id="depart" name="depart">
                        <option value="CS">Computer Science</option>
                        <option value="SE">Software Engineering</option>
                        <option value="IS">Information Science</option>
                        <option value="ME">Mechanical Engineering</option>
                        <option value="EE">Electrical Engineering</option>
                    </select>
                </div>

                <div class="input_row">
                    <label for="image">Student Image</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <span class="error" id="image-error"></span>
                </div>

                <button type="submit">Add Student</button>
            </form>
        </div>
    </section>

    <script>
    function validateForm() {
        let isValid = true;
        const errors = {};

        // Reset previous errors
        document.querySelectorAll('.error').forEach(error => error.textContent = '');
        document.querySelectorAll('input').forEach(input => input.classList.remove('error-input'));

        // Validate Full Name
        const fullname = document.getElementById('fullname').value.trim();
        if (fullname.length < 3) {
            errors.fullname = 'Full name must be at least 3 characters long';
            isValid = false;
        }

        // Validate Email
        const email = document.getElementById('email').value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            errors.email = 'Please enter a valid email address';
            isValid = false;
        }

        // Validate Password
        const password = document.getElementById('password').value;
        if (password.length < 6) {
            errors.password = 'Password must be at least 6 characters long';
            isValid = false;
        }

        // Validate Birth Date
        const birthdate = new Date(document.getElementById('birthdata').value);
        const today = new Date();
        const age = today.getFullYear() - birthdate.getFullYear();
        if (age < 15 || age > 25) {
            errors.birthdate = 'Age must be between 15 and 25 years';
            isValid = false;
        }

        // Validate Image
        const image = document.getElementById('image');
        if (image.files.length > 0) {
            const file = image.files[0];
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            const maxSize = 5 * 1024 * 1024; // 5MB

            if (!allowedTypes.includes(file.type)) {
                errors.image = 'Only JPG, JPEG, PNG & GIF files are allowed';
                isValid = false;
            }

            if (file.size > maxSize) {
                errors.image = 'File size must be less than 5MB';
                isValid = false;
            }
        } else {
            errors.image = 'Please select an image';
            isValid = false;
        }

        // Display errors if any
        for (const [field, message] of Object.entries(errors)) {
            const errorElement = document.getElementById(`${field}-error`);
            if (errorElement) {
                errorElement.textContent = message;
                document.getElementById(field).classList.add('error-input');
            }
        }

        return isValid;
    }

    // Real-time validation
    document.querySelectorAll('input').forEach(input => {
        input.addEventListener('input', function() {
            const errorElement = document.getElementById(`${this.id}-error`);
            if (errorElement) {
                errorElement.textContent = '';
            }
            this.classList.remove('error-input');
        });
    });
    </script>
</body>

</html>