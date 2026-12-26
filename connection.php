<?php 
$serverName="localhost";
$username="root";
$password="";

$connection=mysqli_connect($serverName,$username,$password);

if($connection){
    echo "connected successfully";
}
else{
    echo "error in connection". mysqli_error($connection);
    }
?>