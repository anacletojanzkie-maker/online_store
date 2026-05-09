<?php
$conn = new mysqli("localhost","root","","online_store");

if($conn->connect_error){
    die("Connection Failed");
}

if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>