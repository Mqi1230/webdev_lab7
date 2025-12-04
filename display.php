<?php
include 'auth.php'; // Include session check

$conn = mysqli_connect("localhost:3307", "root", "", "lab_7");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

$sql = "SELECT matric, name, role AS accessLevel FROM users";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="style.css">

    <title>Users List</title>
    <style>
        table { border-collapse: collapse; width: 70%; }
        th, td { padding: 15px; border: 1px solid #333; }
        th { background-color: #f2f2f2; }
        a.button { padding: 5px 10px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 3px; margin-right: 5px; }
        a.delete { background-color: #f44336; }
    </style>
</head>
<body>
<h2>Users Table</h2>
<table>
    <tr>
        <th>Matric</th>
        <th>Name</th>
        <th>Access Level</th>
        <th>Actions</th>
    </tr>
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>".$row['matric']."</td>";
            echo "<td>".$row['name']."</td>";
            echo "<td>".$row['accessLevel']."</td>";
            echo "<td>
                    <a href='update_user.php?matric=".$row['matric']."' class='button'>Update</a>
                    <a href='delete_user.php?matric=".$row['matric']."' class='button delete' onclick='return confirm(\"Are you sure?\");'>Delete</a>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No records found</td></tr>";
    }
    ?>
</table>

<br>
<a href="logout.php">Logout</a>
</body>
</html>
<?php
mysqli_close($conn);
?>
