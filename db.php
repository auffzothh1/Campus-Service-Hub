<?php
$conn = new mysqli("localhost","root","","campus_hub");

if($conn->connect_error){
    die("Connection failed");
}
?>