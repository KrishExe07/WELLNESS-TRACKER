<?php
session_start();
include 'config.php'; // database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // check if user exists by username or email
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // verify hashed password
        if (password_verify($password, $user['password'])) {
            // create session for user
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['fullname'] = $user['fullname'];

            echo "<script>
                alert('Login successful! Welcome, {$user['fullname']}');
                window.location.href='../dashboard.html';
            </script>";
        } else {
            echo "<script>
                alert('Incorrect password. Please try again.');
                window.history.back();
            </script>";
        }
    } else {
        echo "<script>
            alert('User not found. Please check your username or email.');
            window.history.back();
        </script>";
    }

    $stmt->close();
    $conn->close();
}
?>
