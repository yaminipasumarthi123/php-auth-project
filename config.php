<?php
$host="localhost";
$dbname="auth_db";
$username="root";
$password="";
$conn=mysqli_connect($host,$username,$password,$dbname);

if(!$conn)
{
    die("connection failed :".mysqli_connect_error);
}
?>