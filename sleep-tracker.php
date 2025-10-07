<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

include 'config.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bedtime = $_POST['bedtime'] ?? '';
    $wakeup = $_POST['wakeup'] ?? '';
    $hours = $_POST['hours'] ?? 0;
    $user_id = $_SESSION['user_id'];

    if (!empty($bedtime) && !empty($wakeup)) {
        $stmt = $conn->prepare("INSERT INTO sleep_log (user_id, bedtime, wakeup, hours, log_date) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("issd", $user_id, $bedtime, $wakeup, $hours);
        $stmt->execute();
        $stmt->close();

        echo "<script>alert('Sleep log saved!'); window.location='sleep-tracker.php';</script>";
    } else {
        echo "<script>alert('Please fill all required fields.');</script>";
    }
}

// Fetch recent sleep logs
$stmt = $conn->prepare("SELECT * FROM sleep_log WHERE user_id=? ORDER BY log_date DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="style.css" />
  <title>Sleep Tracker</title>
</head>
<body>

<header>
  <h1>🛌 Sleep Tracker</h1>
  <nav>
    <a href="dashboard.php">Dashboard</a> |
    <a href="mood-log.php">Mood Log</a> |
    <a href="diet-log.php">Diet Log</a> |
    <a href="mindfulness.php">Mindfulness</a> |
    <a href="profile.php">Profile</a>
    <a href="backend/logout.php">Logout</a>
  </nav>
</header>

<main>
<section>
  <h2>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?>!</h2>
  <form action="sleep-tracker.php" method="post">
    <label>Bedtime:</label><br/>
    <input type="time" name="bedtime" required><br/><br/>
    <label>Wake-up Time:</label><br/>
    <input type="time" name="wakeup" required><br/><br/>
    <label>Total Hours Slept:</label><br/>
    <input type="number" name="hours" step="0.1" min="0" max="24"><br/><br/>
    <button type="submit">Log Sleep</button>
  </form>
</section>

<section>
  <h3>Recent Sleep Logs</h3>
  <table border="1">
    <tr>
      <th>Date</th>
      <th>Bedtime</th>
      <th>Wake-up</th>
      <th>Hours</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".date("F d, Y", strtotime($row['log_date']))."</td>
                    <td>".htmlspecialchars($row['bedtime'])."</td>
                    <td>".htmlspecialchars($row['wakeup'])."</td>
                    <td>".htmlspecialchars($row['hours'])."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No sleep logs yet.</td></tr>";
    }
    ?>
  </table>
</section>
</main>

<footer>
  <p>© 2025 Wellness Tracker | Track Sleep, Feel Better</p>
</footer>

</body>
</html>
<?php $conn->close(); ?>
