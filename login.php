<?php
session_start();

require_once 'admin/connection.php';
require_once 'sanitise.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Method not allowed.";
    exit;
}

// Basic presence checks
if (!isset($_POST['username'], $_POST['password'])) {
    echo "Please provide username and password.";
    exit;
}

$username = sanitise($_POST['username']);
$password = $_POST['password']; // Raw password for verification

// Prepared statement to fetch user by username
$sql = "SELECT id, username, password FROM admin WHERE username = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // If no user found
    if ($result->num_rows === 0) {
        echo "No user found with the username: '$username'.";
        $stmt->close();
        $conn->close();
        exit;
    }

    $user = $result->fetch_assoc();
    $stored = $user['password'];

    // Check if the password matches (hashed or plain-text)
    if (password_verify($password, $stored) || hash_equals($stored, $password)) {
        // Password is correct, start the session
        session_regenerate_id(true);  // Prevent session fixation
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_id'] = $user['id'];

        // Redirect to admin area
        header('Location: admin/index.php');
        exit;
    } else {
        echo "Invalid username or password.";
    }

    $stmt->close();
} else {
    // SQL prepare failed
    echo "An error occurred while preparing the query.";
}

$conn->close();
?>
