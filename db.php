<?php
function db_connect(){
    $host = "localhost";
    $user = "root";
    $pass = "mysql password add here ";
    $db = "database connection name";

    $conn = new mysqli($host, $user, $pass, $db);

    if($conn->connect_error){
        die("database faild here".$conn->connect_error);
    }
    //unicode 
    $conn->set_charset("utf8mb4");

    return $conn;
}
?>