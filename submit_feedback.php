<?php
include 'db.php'; 

error_reporting(E_ALL);
ini_set('display_errors', 1);
if ($_SERVER["REQUEST_METHOD"] == "POST") {

$name = $_POST['name'];
$email = $_POST['email'];
$orderId = $_POST['orderId'] ?? null;
$rating = $_POST['rating'];

$sql = "INSERT INTO feedback (name, email, orderId, rating)
VALUES ('$name', '$email', '$orderId', '$rating')";
if ($conn->query($sql) === TRUE) {
echo "<h2> Thank you, $name! Your feedback has been saved.</h2>";
echo "<a href='feedback.html'>Go Back</a>";
} else {
echo " Error: " . $conn->error;
}
}
?>