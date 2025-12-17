<?php
 include 'connect.php';

 if(isset($_GET['id'])){
    $id=$_GET['id'];

    $conn->query("DELETE FROM account WHERE id=$id");
        header("Location:create.php");
        exit();
    }else{
        echo "Invalid request";
    }
    $conn->close();
 
?>