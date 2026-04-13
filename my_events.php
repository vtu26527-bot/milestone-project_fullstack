<?php
session_start();
include 'db.php';

$user = $_SESSION['user'];

$query = "
SELECT events.title, events.description, events.event_date
FROM registrations
JOIN events ON registrations.event_id = events.id
WHERE registrations.user_email = '$user'
";

$result = $conn->query($query);
?>

<link rel="stylesheet" href="css/style.css">

<div class="dashboard">
    <h2>My Registered Events</h2>

    <?php while($row = $result->fetch_assoc()){ ?>
        <div class="card">
            <h3><?php echo $row['title']; ?></h3>
            <p><?php echo $row['description']; ?></p>
            <small><?php echo $row['event_date']; ?></small>
        </div>
    <?php } ?>
</div>