<?php
include 'db.php'; // include the database connection

$sql = "SELECT * FROM recipes";
$result = $conn->query($sql);

$recipes = [];

while ($row = $result->fetch_assoc()) {
  $recipes[] = $row;
}

// 🔽 Add this to tell the browser it's JSON
header('Content-Type: application/json');

echo json_encode($recipes); // send data back to frontend
?>