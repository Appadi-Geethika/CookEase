<?php
include 'db.php';

$result = $conn->query("SELECT email, subscribed_at FROM subscriptions ORDER BY subscribed_at DESC");
echo "<h2>CookEase Subscribers</h2>";
echo "<table border='1' cellpadding='8' cellspacing='0'>
        <tr><th>Email</th><th>Subscribed At</th></tr>";
while ($row = $result->fetch_assoc()) {
  echo "<tr><td>" . htmlspecialchars($row['email']) . "</td><td>" . $row['subscribed_at'] . "</td></tr>";
}
echo "</table>";
$conn->close();
?>