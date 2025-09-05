<?php
include 'db_silent.php';  // ✅ Silent DB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $review = trim($_POST['review'] ?? '');

    if ($name !== '' && $review !== '') {
        $stmt = $conn->prepare("INSERT INTO reviews (name, review) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $review);
        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "error";
        }
        $stmt->close();
    } else {
        echo "empty";
    }
}
?>