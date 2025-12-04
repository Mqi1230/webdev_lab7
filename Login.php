<?php
session_start();

if (isset($_POST['matric']) && isset($_POST['password'])) {

    // Connect to database
    $conn = mysqli_connect("localhost:3307", "root", "", "lab_7");
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $matric = $_POST['matric'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT password FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user'] = $matric;
            header("Location: display.php");
            exit();
        } else {
            echo "Invalid username or password,try <a href='login.html'>login</a> again.";
        }
    } else {
        echo "Invalid username or password,try <a href='login.html'>login</a> again.";
    }

    $stmt->close();
    $conn->close();

} else {
    // If someone opens login.php directly without submitting the form
    header("Location: login.html");
    exit();
}
?>
