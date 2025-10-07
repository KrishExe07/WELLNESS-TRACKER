<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

include 'config.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $breakfast = $_POST['breakfast'] ?? '';
    $lunch = $_POST['lunch'] ?? '';
    $dinner = $_POST['dinner'] ?? '';
    $notes = $_POST['notes'] ?? '';
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO diet_log (user_id, breakfast, lunch, dinner, notes, log_date) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("issss", $user_id, $breakfast, $lunch, $dinner, $notes);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Meal log submitted successfully!'); window.location='diet-log.php';</script>";
}

// Fetch recent diet logs
$stmt = $conn->prepare("SELECT * FROM diet_log WHERE user_id=? ORDER BY log_date DESC");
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
  <title>Diet Log</title>
</head>
<body>

<header>
  <h1>🥗 Diet Log</h1>
  <nav>
    <a href="dashboard.php">Dashboard</a> |
    <a href="mood-log.php">Mood Log</a> |
    <a href="sleep-tracker.php">Sleep Tracker</a> |
    <a href="mindfulness.php">Mindfulness</a> |
    <a href="profile.php">Profile</a>
    <a href="backend/logout.php">Logout</a>
  </nav>
</header>

<main>
<section>
  <h2>Log Your Meals</h2>
  <form action="diet-log.php" method="post">
    <label>Breakfast:</label><br/>
    <input type="text" name="breakfast" placeholder="E.g. Poha, Milk" /><br/><br/>
    <label>Lunch:</label><br/>
    <input type="text" name="lunch" placeholder="E.g. Roti, Sabzi" /><br/><br/>
    <label>Dinner:</label><br/>
    <input type="text" name="dinner" placeholder="E.g. Khichdi, Curd" /><br/><br/>
    <label>Additional Notes:</label><br/>
    <textarea name="notes" rows="4" cols="40"></textarea><br/><br/>
    <button type="submit">Submit Meal Log</button>
  </form>
</section>

<section>
  <h3>Meal History</h3>
  <table border="1">
    <tr>
      <th>Date</th>
      <th>Breakfast</th>
      <th>Lunch</th>
      <th>Dinner</th>
      <th>Notes</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".date("F d, Y", strtotime($row['log_date']))."</td>
                    <td>".htmlspecialchars($row['breakfast'])."</td>
                    <td>".htmlspecialchars($row['lunch'])."</td>
                    <td>".htmlspecialchars($row['dinner'])."</td>
                    <td>".htmlspecialchars($row['notes'])."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No meal logs yet.</td></tr>";
    }
    ?>
  </table>
</section>
</main>

<footer>
  <p>© 2025 Wellness Tracker | Eat Right, Stay Bright!</p>
</footer>

</body>
</html>
<?php $conn->close(); ?>
