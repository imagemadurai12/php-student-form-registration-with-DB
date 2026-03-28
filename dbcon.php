<?php

$servername="localhost";
$username="root";
$password="";
$databasename="student_information";

$con = mysqli_connect($servername,$username,$password,$databasename);

if (!$con) {
    die('Connection Failed' . mysqli_connect_error());
}
// else{
//     echo 'working properly';
// }
