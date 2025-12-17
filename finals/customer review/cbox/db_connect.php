
<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "niko_gaming";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("connection Filed: " . $conn->connect_error);
// }else{
//      echo"Connect Successfully!!";
}

?>


