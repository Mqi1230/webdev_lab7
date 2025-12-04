<?php
include 'auth.php'; // Protect page

$conn = mysqli_connect("localhost:3307", "root", "", "lab_7");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

if (isset($_GET['matric'])) {
    $matric = $_GET['matric'];
    $stmt = $conn->prepare("DELETE FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);

    $stmt->execute();
    $stmt->close();
}

$conn->close();
header("Location: display.php"); // Redirect back to display
exit();
?>
