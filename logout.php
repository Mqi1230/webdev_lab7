<?php
session_start();
session_destroy(); // End session
header("Location: login.html");
exit();
?>
