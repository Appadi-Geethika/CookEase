<?php
include 'db_silent.php';

$sql = "SELECT name, review FROM reviews ORDER BY created_at DESC";
$result = $conn->query($sql);

$reviews = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $reviews[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($reviews);
?>