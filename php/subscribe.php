<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_POST['email'])) {
        echo "missing_email";
        exit;
    }

    $email = trim($_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "invalid_email";
        exit;
    }

    // Check if already subscribed
    $check = $conn->prepare("SELECT id FROM subscriptions WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "duplicate";
    } else {
        $stmt = $conn->prepare("INSERT INTO subscriptions (email) VALUES (?)");
        $stmt->bind_param("s", $email);
        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "insert_error";
        }
        $stmt->close();
    }

    $check->close();
    $conn->close();

} else {
    echo "invalid_method";
}
?>