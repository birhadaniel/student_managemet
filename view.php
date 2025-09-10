<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="select.css">
    <style>
    body {
        background-color: rgb(36, 96, 224);
    }

    .table_column {
        display: flex;
        flex-direction: column;
        gap: 10px;
        align-items: center;
    }

    .table_column table {
        border-collapse: collapse;
    }

    .table_column tr th,
    td {
        border: 1px solid black;
        padding: 10px;
        font-size: 20px;
        width: 200px;
        text-align: center;
    }

    td .btn4 {
        background-color: rgb(23, 151, 23);
        padding: 8px 15px;
    }

    .table_column h1 {
        font-size: 25px;
        color: #fff;
        font-family: sans-serif;
    }

    .table_column .pro {
        object-fit: cover;
        border-radius: 50%;
        width: 200px;
        height: 200px;
    }
    </style>
</head>

<body>
    <?php
     include "dbconnection.php";
     include "nav.php";
    ?>

    <?php
        $id=$_GET["id"];
        $q= "SELECT *FROM users WHERE Sid='$id'";
        $stm = $db->prepare($q);
        $stm->execute();
        $user=$stm->fetch(PDO::FETCH_ASSOC);

      ?>


    <div class="table_column">
        <h1>Student Information</h1>
        <table>
            <tr>
                <th>Profile</th>
                <td><img class="pro" src="uploads/<?= $user['image']?>"></td>
            </tr>
            <tr>
                <th>StudentId</th>
                <td><?= $user['Sid']?></td>
            </tr>
            <tr>
                <th>FirstName</th>
                <td><?= $user['fname']?></td>
            </tr>
            <tr>
                <th>LastName</th>
                <td><?= $user['lname']?></td>
            </tr>
            <tr>
                <th>UserName</th>
                <td><?= $user['username']?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= $user['email']?></td>
            </tr>
            <tr>
                <th>Course</th>
                <td><?= $user['course']?></td>
            </tr>
            <tr>
                <th>Birthdata</th>
                <td><?= $user['birthdata']?></td>
            </tr>
            <tr>
                <th>Phone Number</th>
                <td><?= $user['phone']?></td>
            </tr>
            <tr>
                <th>Gender</th>
                <td><?= $user['gender']?></td>
            </tr>
            <tr>
                <th>Address</th>
                <td><?= $user['address']?></td>
            </tr>
            <tr>
                <th>Password</th>
                <td><?= $user['password']?></td>
            </tr>
            <tr>
                <th>Action</th>
                <td><a href="select.php?id=<?= $user['Sid'] ?>"><button class="btn4">Back</button></a></td>
            </tr>
        </table>
    </div>
</body>

</html>