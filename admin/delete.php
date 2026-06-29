<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


include '../config.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM inquiries WHERE id='$id'");

header("Location: dashboard");

?>