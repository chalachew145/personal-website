<?php 
include"connection.php";
$database="CREATE DATABASE My_personal_website";
$result=mysqli_query($connection,$database);
if($result){
    echo "database created successfully";
}
else{
    echo "error in creating database". mysqli_error($connection);
}
?>