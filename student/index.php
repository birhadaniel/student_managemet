<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="css/nav.css">
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body {
        margin: 0;
        background: #2B547E;
        font-family: 'Poppins', sans-serif;
    }

    .navitems {
        padding: 0 7%;
    }

    section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 7%;
        color: white;
    }

    .home_page {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 30px;
        justify-content: center;
        /* margin-top: 20px; */
    }

    .image_page {
        max-width: 1000px;
        height: 600px;
    }

    h1 {
        font-size: 60px;
        color: #fff;
        text-transform: capitalize;
        font-weight: bold;
    }

    .home_page a button {
        margin-top: 20px;
        font-size: 20px;
        border-radius: 30px;
        background-color: #FFA500;
        height: 50px;
        width: 150px;
        color: white;
    }

    .home_page a button:hover {
        border: 2px solid #FFA500;
        background: #2B547E;
    }

    @media (max-width: 968px) {
        section {
            flex-direction: column;
            width: 100%;
            text-align: center;
            padding: 2rem 7%;
        }

        .home_page {
            align-items: center;
        }

        .image_page {
            max-width: 100%;
        }
    }

    @media (max-width: 768px) {
        .navitems {
            flex-direction: column;
            padding: 1rem;
            gap: 1rem;
        }

        .links {
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        section {
            padding: 2rem 1rem;
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .navitems span {
            flex-direction: column;
            text-align: center;
        }

        h1 {
            font-size: 1.5rem;
        }

        .home_page a button {
            font-size: 1rem;
            padding: 0.6rem 1.5rem;
        }
    }
    </style>
</head>

<body>
    <div class="navitems">
        <span>
            <img src="images/download.png" alt="">
            <h3>Student Management</h3>
        </span>
        <nav class="links">
            <li><a href="#">Home</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">Service</a></li>
        </nav>
    </div>
    <section>
        <div class="home_page">
            <h1>Welcome to the Student Management System</h1>
            <a href="login.php">
                <button>GO Use</button>
            </a>
        </div>
        <div class="image_page">
            <img src="images/hero-image.png" alt="">
        </div>

    </section>
</body>

</html>