<?php
include 'auth.php'; // Protect page

$conn = mysqli_connect("localhost:3307", "root", "", "lab_7");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

if (isset($_GET['matric'])) {
    $matric = $_GET['matric'];
    $stmt = $conn->prepare("SELECT name, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $stmt->bind_result($name, $role);
    $stmt->fetch();
    $stmt->close();
} elseif (isset($_POST['update'])) {
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET name=?, role=? WHERE matric=?");
    $stmt->bind_param("sss", $name, $role, $matric);

    if ($stmt->execute()) {
        header("Location: display.php");
        exit();
    } else {
        echo "Error updating user: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
    exit();
} else {
    header("Location: display.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="style.css">

    <title>Update User</title>
</head>
<body>
<h2>Update User</h2>
<form method="POST" action="update_user.php">
    <label>Matric:</label>
    <input type="text" name="matric" value="<?php echo $matric; ?>" readonly><br><br>

    <label>Name:</label>
    <input type="text" name="name" value="<?php echo $name; ?>" required><br><br>

    <label>Access Level:</label>
    <select name="role" required>
        <option value="student" <?php if($role=='student') echo 'selected'; ?>>Student</option>
        <option value="lecturer" <?php if($role=='lecturer') echo 'selected'; ?>>Lecturer</option>
    </select><br><br>

    <input type="submit" name="update" value="Update">
    <a href="display.php">Cancel</a>
</form>
</body>
</html>
