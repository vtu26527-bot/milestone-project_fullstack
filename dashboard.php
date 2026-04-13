<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            font-family: 'Segoe UI';
            background: linear-gradient(135deg, #1f4037, #99f2c8);
            margin: 0;
            color: white;
        }

        .header {
            background: rgba(0,0,0,0.3);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 {
            margin: 0;
        }

        .logout {
            background: #ff4b5c;
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
        }

        .logout:hover {
            background: #ff1e3c;
        }

        .dashboard {
            width: 85%;
            margin: 40px auto;
        }

        .welcome {
            text-align: center;
            margin-bottom: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: rgba(255,255,255,0.15);
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            backdrop-filter: blur(10px);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-8px);
            background: rgba(255,255,255,0.25);
        }

        .card h3 {
            margin-bottom: 10px;
        }

        .card a {
            text-decoration: none;
            color: white;
        }

        .btn {
            margin-top: 15px;
            display: inline-block;
            padding: 10px 20px;
            border-radius: 8px;
            background: #00c9ff;
            color: black;
            font-weight: bold;
        }

        .btn:hover {
            background: #92fe9d;
        }
    </style>
</head>

<body>

<div class="header">
    <h2>🎓 Campus Event Portal</h2>
    <a class="logout" href="logout.php">Logout</a>
</div>

<div class="dashboard">

    <div class="welcome">
        <h1>Welcome, <?php echo $user; ?> 👋</h1>
        <p>Select an option below</p>
    </div>

    <div class="cards">

        <!-- View Events -->
        <div class="card">
            <h3>📅 View Events</h3>
            <p>See all available campus events</p>
            <a href="view_events.php">
                <div class="btn">View Events</div>
            </a>
        </div>

        <!-- Register Events -->
        <div class="card">
            <h3>📝 Register</h3>
            <p>Register for exciting events</p>
            <a href="view_events.php">
                <div class="btn">Register Now</div>
            </a>
        </div>

        <!-- My Events -->
        <div class="card">
            <h3>✅ My Events</h3>
            <p>View your registered events</p>
            <a href="my_events.php">
                <div class="btn">My Events</div>
            </a>
        </div>

        <!-- Extra Feature -->
        <div class="card">
            <h3>⭐ Highlights</h3>
            <p>Upcoming featured events</p>
            <a href="view_events.php">
                <div class="btn">Explore</div>
            </a>
        </div>

    </div>

</div>

</body>
</html>s