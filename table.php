<?php 
include"connection.php";
$table="CREATE TABLE message(id INT AUTO_INCREMENT PRIMARY KEY,
                             visitor_name VARCHAR(100) NOT NULL,
                             visitor_email VARCHAR(100) NOT NULL,
                             visitor_message text NOT NULL,
                             created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP )";
mysqli_select_db($connection,"My_personal_website");
$result=mysqli_query($connection,$table);

if($result){
    echo "table created successfully";
}
else{
    echo "error in table creating". mysqli_error($connection);
}
?>