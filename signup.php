<?php
include 'config.php'; // database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    // check password match
    if ($password !== $confirm) {
        die("<script>alert('Passwords do not match!'); window.history.back();</script>");
    }

    // hash password for security
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // check if email or username already exists
    $check = $conn->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
    $check->bind_param("ss", $email, $username);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        die("<script>alert('Email or username already exists!'); window.history.back();</script>");
    }

    // insert into database
    $stmt = $conn->prepare("INSERT INTO users (fullname, email, username, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $username, $hashedPassword);

    if ($stmt->execute()) {
        echo "<script>alert('Account created successfully! You can now login.'); window.location.href='../login.html';</script>";
    } else {
        echo "<script>alert('Something went wrong!'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
