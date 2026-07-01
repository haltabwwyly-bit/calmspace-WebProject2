<?php
$conn =mysqli_connect("localhost","root","","calmspace");
if (!$conn){
    die ("Connection Failed : ".mysql_connect_error());

}
session_start();
?>