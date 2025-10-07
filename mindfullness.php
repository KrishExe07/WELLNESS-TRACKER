<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

include 'config.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reflection = $_POST['reflection'] ?? '';
    $user_id = $_SESSION['user_id'];

    if (!empty($reflection)) {
        $stmt = $conn->prepare("INSERT INTO mindfulness_log (user_id, reflection, log_date) VALUES (?, ?, NOW())");
        $stmt->bind_param("is", $user_id, $reflection);
        $stmt->execute();
        $stmt->close();

        echo "<script>alert('Reflection saved!'); window.location='mindfulness.php';</script>";
    } else {
        echo "<script>alert('Please type your reflection before saving.');</script>";
    }
}

// Fetch past reflections
$stmt = $conn->prepare("SELECT * FROM mindfulness_log WHERE user_id=? ORDER BY log_date DESC");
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
  <title>Mindfulness Room</title>
</head>
<body>

<header>
  <h1>🧘 Mindfulness Room</h1>
  <nav>
    <a href="dashboard.php">Dashboard</a> |
    <a href="mood-log.php">Mood Log</a> |
    <a href="sleep-tracker.php">Sleep Tracker</a> |
    <a href="diet-log.php">Diet Log</a> |
    <a href="quotes.php">Quotes</a> |
    <a href="profile.php">Profile</a>
    <a href="backend/logout.php">Logout</a>
  </nav>
</header>

<main>
<section>
  <h2>Take a Deep Breath...</h2>
  <p>Welcome to your digital chill zone! Take a few minutes to relax and recharge. Try one of these mindfulness activities:</p>
  <ul>
    <li>4-7-8 Breathing: Inhale 4s, hold 7s, exhale 8s.</li>
    <li>Box Breathing: Inhale – Hold – Exhale – Hold (4s each)</li>
    <li>Body Scan: Close eyes and focus from head to toe.</li>
  </ul>
</section>

<section>
  <h3>🎧 Guided Meditation</h3>
  <iframe width="360" height="200"
    src="https://www.youtube.com/embed/inpok4MKVLM"
    title="10 Minute Meditation"
    allowfullscreen>
  </iframe>
</section>

<section>
  <h3>Reflect</h3>
  <form action="mindfulness.php" method="post">
    <label>How are you feeling after this session?</label><br/>
    <textarea name="reflection" rows="4" cols="50" placeholder="Type your thoughts..."></textarea><br/><br/>
    <button type="submit">Save Reflection</button>
  </form>

  <h3>Past Reflections</h3>
  <ul>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<li><strong>".date("F d, Y", strtotime($row['log_date'])).":</strong> ".htmlspecialchars($row['reflection'])."</li>";
        }
    } else {
        echo "<li>No reflections yet.</li>";
    }
    ?>
  </ul>
</section>
</main>

<footer>
  <p>© 2025 Wellness Tracker | Breathe, Pause, Reset</p>
</footer>

</body>
</html>
<?php $conn->close(); ?>
