<?php
session_start();
include 'db.php';

$user = $_SESSION['user'];

if(isset($_GET['register'])){
    $event_id = $_GET['register'];

    $conn->query("INSERT INTO registrations(user_email, event_id) VALUES('$user', '$event_id')");
    echo "<script>alert('Registered Successfully');</script>";
}

$result = $conn->query("SELECT * FROM events");
?>

<link rel="stylesheet" href="css/style.css">

<div class="dashboard">
    <h2>Available Events</h2>

    <?php while($row = $result->fetch_assoc()){ ?>
        <div class="card">
            <h3><?php echo $row['title']; ?></h3>
            <p><?php echo $row['description']; ?></p>
            <small><?php echo $row['event_date']; ?></small><br><br>

            <a href="view_events.php?register=<?php echo $row['id']; ?>">
                <button>Register</button>
            </a>
        </div>
    <?php } ?>
</div>