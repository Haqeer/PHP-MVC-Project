<?php
$servername = "localhost";
$usename = "root";
$password = "";
$bdname = "codewithabrar";
mysqli_report(MYSQLI_REPORT_STRICT);

try{
    $conn = new mysqli($servername, $usename, $password, $bdname);
}catch(Exception $exe){
    echo "Connection Failed: ".$exe->getMessage();
}


?>