<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="style.css" />
  <title>Dashboard - Wellness Tracker</title>
</head>
<body>

  <header>
    <h1> Student Dashboard</h1>
    <nav>
      <a href="dashboard.php">Dashboard</a> |
      <a href="mood-log.html">Mood Log</a> |
      <a href="sleep-tracker.html">Sleep Tracker</a> |
      <a href="diet-log.html">Diet Log</a> |
      <a href="mindfulness.html">Mindfulness Room</a> |
      <a href="quotes.html">Quotes</a> |
      <a href="profile.html">Profile</a>
      <div class="logo-container">
        <img src="images/vecteezy_human-fitness-wellness-logo_6723794.jpg" alt="Wellness Tracker Logo" class="logo" />
      </div>
    </nav>
  </header>

  <main>
    <section>
      <h2>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?>!</h2>
      <p>Here's your quick wellness summary for today:</p>

      <ul>
        <li><strong>Today's Mood:</strong> Happy</li>
        <li><strong>Sleep Duration:</strong> 6.5 hours</li>
        <li><strong>Meals Logged:</strong> Breakfast, Lunch, Dinner</li>
        <li><strong>Mindfulness:</strong> 10 mins meditation completed</li>
      </ul>
    </section>

    <section>
      <h3>Quick Access</h3>
      <ul>
        <li><a href="mood-log.html">Update Mood</a></li>
        <li><a href="sleep-tracker.html">Log Sleep</a></li>
        <li><a href="diet-log.html">Add Meals</a></li>
        <li><a href="mindfulness.html">Visit Mindfulness Room</a></li>
        <li><a href="quotes.html">Read Motivation</a></li>
        <li><a href="profile.html">Edit Profile</a></li>
      </ul>
    </section>
  </main>

  <footer>
    <p>© 2025 Wellness Tracker | Your Daily Companion</p>
    <a href="backend/logout.php">Logout</a>
  </footer>
</body>
</html>
