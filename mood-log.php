<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

include 'config.php'; // database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mood = $_POST['mood'] ?? '';
    $note = $_POST['note'] ?? '';
    $user_id = $_SESSION['user_id'];

    if (!empty($mood)) {
        $stmt = $conn->prepare("INSERT INTO mood_log (user_id, mood, note, log_date) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iss", $user_id, $mood, $note);
        $stmt->execute();
        $stmt->close();

        echo "<script>alert('Mood logged successfully!'); window.location='mood-log.php';</script>";
    } else {
        echo "<script>alert('Please select your mood!');</script>";
    }
}

// Fetch mood history for this user
$stmt = $conn->prepare("SELECT * FROM mood_log WHERE user_id=? ORDER BY log_date DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- HTML starts here -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="style.css" />
  <title>Mood Log</title>
</head>
<body>

<header>
  <h1>🧠 Mood Log</h1>
  <nav>
    <a href="dashboard.php">Dashboard</a> |
    <a href="sleep-tracker.php">Sleep Tracker</a> |
    <a href="diet-log.php">Diet Log</a> |
    <a href="mindfulness.php">Mindfulness</a> |
    <a href="profile.php">Profile</a>
    <a href="backend/logout.php">Logout</a>
  </nav>
</header>

<main>
  <section>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?>!</h2>
    <form action="mood-log.php" method="post">
      <label>Select Mood:</label><br/>
      <input type="radio" name="mood" value="Happy" required> Happy<br/>
      <input type="radio" name="mood" value="Sad"> Sad<br/>
      <input type="radio" name="mood" value="Angry"> Angry<br/>
      <input type="radio" name="mood" value="Tired"> Tired<br/>
      <input type="radio" name="mood" value="Excited"> Excited<br/><br/>
      <label>Note:</label><br/>
      <textarea name="note" rows="4" cols="40"></textarea><br/><br/>
      <button type="submit">Submit Mood</button>
    </form>
  </section>

  <section>
    <h3>Mood History</h3>
    <table border="1">
      <tr>
        <th>Date</th>
        <th>Mood</th>
        <th>Note</th>
      </tr>
      <?php
      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>".date("F d, Y", strtotime($row['log_date']))."</td>
                      <td>".htmlspecialchars($row['mood'])."</td>
                      <td>".htmlspecialchars($row['note'])."</td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='3'>No mood logs yet.</td></tr>";
      }
      ?>
    </table>
  </section>
</main>

</body>
</html>
<?php $conn->close(); ?>
