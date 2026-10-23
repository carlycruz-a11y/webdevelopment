<?php
if (isset($_GET["id"])) {
    $id = $_GET["id"];

$servername = "localhost";
$username = "root";
$password = "";
$database = "employee_track";
$port = 3307; //please note that this is here because without it, mysql wont connect, if youre using a 3306 port, make this into a comment

$connection = new mysqli($servername, $username, $password, $database, $port);

$sql = "DELETE FROM employees WHERE id=$id";
$connection->query($sql);

}

header("location: /employee_track/index.php");
exit;
?>