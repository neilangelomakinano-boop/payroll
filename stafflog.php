<?php
include('admin/connection.php');
include('sanitise.php');

// Sanitize user input
$staff_id = sanitise($_POST['staff_id']);
$username = sanitise($_POST['username']);
$password = sanitise($_POST['password']);

// Prepared statement to prevent SQL injection
$qry = "SELECT * FROM register_staff WHERE staff_id = ? AND username = ? AND password = ?";
if ($stmt = $conn->prepare($qry)) {
    $stmt->bind_param("sss", $staff_id, $username, $password); // "sss" means 3 strings
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->num_rows;

    if ($count == 1) {
        session_start();
        $_SESSION['staff_id'] = $staff_id;
        header('Location: employee/index.php');
        exit;
    } else {
        echo "Invalid login";
    }

    // Close the statement
    $stmt->close();
} else {
    // Error in preparing the statement
    echo "An error occurred while preparing the query.";
}

// Close the database connection
$conn->close();
?>
