<?php
$host = "localhost";     
$user = "root";          
$pass = "";              
$db = "cookease";        

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die("❌ Connection failed: " . $conn->connect_error);
} else {
  echo "✅ Connected successfully to CookEase database!";
}
?>