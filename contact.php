<?php
require "connection.php";
if(isset($_POST['send_message']))
{
	$visitor_name=$_POST['name'];
	$visitor_email=$_POST['email'];
	$visitor_message=$_POST['message'];
    $qry= "INSERT INTO Message(visitor_name, visitor_email, visitor_message)
                              VALUES ('$visitor_name', '$visitor_email', '$visitor_message')";
mysqli_select_db($connection, "My_personal_website");
$result=mysqli_query($connection, $qry);
if($result)
{
	header("location:index.html");
}
else{
    echo "error in inserting data".mysqli_error($connection);
	}
}