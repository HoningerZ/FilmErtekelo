<?php
$server="localhost";
$user="root";
$password="";
$database="imdb";

$conn=new mysqli($server,$user,$password,$database);
if ($conn->connect_error) { 
    die("Kapcsolódási hiba: ".$conn->connect_error);
}

$conn->set_charset("utf8");


?>