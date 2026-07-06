<?php



$host="sql202.infinityfree.com";



$user="if0_42294565";



$password="LdkyZTgrEgRVx1P";



$db="if0_42294565_jobsfortechwhiz_chatbot";



$conn=new mysqli(

$host,

$user,

$password,

$db

);



if($conn->connect_error){



die("Database Error");



}

$conn->set_charset("utf8mb4");

?>