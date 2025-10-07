<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

include 'config.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $quote = $_POST['favquote'] ?? '';
    $user_id = $_SESSION['user_id'];

    if (!empty($quote)) {
        $stmt = $conn->prepare("INSERT INTO user_quotes (user_id, quote, log_date) VALUES (?, ?, NOW())");
        $stmt->bind_param("is", $user_id, $quote);
        $stmt->execute();
        $stmt->close();

        echo "<script>alert('Your quote has been saved!'); window.location='quotes.php';</script>";
    } else {
        echo "<script>alert('Please type a quote before saving.');</script>";
    }
}

// Fetch saved quotes
$stmt = $conn->prepare("SELECT * FROM user_quotes WHERE user_id=? ORDER BY log_date DESC");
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
  <title>Motivational Quotes</title>
</head>
<body>

<header>
  <h1>💡 Motivational Quotes</h1>
  <nav>
    <a href="dashboard.php">Dashboard</a> |
    <a href="mood-log.php">Mood Log</a> |
    <a href="sleep-tracker.php">Sleep Tracker</a> |
    <a href="diet-log.php">Diet Log</a> |
    <a href="mindfulness.php">Mindfulness Room</a> |
    <a href="profile.php">Profile</a>
    <a href="backend/logout.php">Logout</a>
  </nav>
</header>

<main>
<section>
  <h2>Daily Dose of Motivation</h2>
  <?php
  $default_quotes = [
      "The future belongs to those who believe in the beauty of their dreams. — Eleanor Roosevelt",
      "Don’t watch the clock; do what it does. Keep going. — Sam Levenson",
      "Success is not final, failure is not fatal: It is the courage to continue that counts. — Winston Churchill",
      "Every day may not be good… but there’s something good in every day. — Alice Morse Earle"
  ];
  foreach ($default_quotes as $dq) {
      echo "<blockquote>$dq</blockquote>";
  }
  ?>
</section>

<section>
  <h3>Your Favorite Quotes</h3>
  <form action="quotes.php" method="post">
    <label>Add a quote you love:</label><br/>
    <textarea name="favquote" rows="3" cols="50" placeholder="Write your favorite quote here..."></textarea><br/><br/>
    <button type="submit">Save Quote</button>
  </form>

  <h3>Saved Quotes</h3>
  <ul>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<li>".htmlspecialchars($row['quote'])." <small>(".date("F d, Y", strtotime($row['log_date'])).")</small></li>";
        }
    } else {
        echo "<li>No saved quotes yet.</li>";
    }
    ?>
  </ul>
</section>
</main>

<footer>
  <p>© 2025 Wellness Tracker | Keep Your Mind Inspired</p>
</footer>

</body>
</html>
<?php $conn->close(); ?>
