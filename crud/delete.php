<?php
session_start();
require_once 'db_con.php';
$id = $_GET['user'];
$sql="DELETE FROM users WHERE id = $id";
$query = $conn->query($sql);
if($query){
    header("Location:index.php");
}else{
    echo "Please try agian";
}

?>