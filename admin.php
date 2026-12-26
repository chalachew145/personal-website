
<?php

include "connection.php";

mysqli_select_db($connection, "My_personal_website");

$username = "chale";
$password = "cha519386";

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$qry = "INSERT INTO Admin (username, password)
        VALUES (?, ?)";


$stmt = mysqli_prepare($connection, $qry);


mysqli_stmt_bind_param(
    $stmt,
    "ss",
    $username,
    $hashed_password
);


if (mysqli_stmt_execute($stmt)) {
    echo "Admin account created successfully!";
} else {
    echo "Error: " . mysqli_error($connection);
}

mysqli_stmt_close($stmt);
mysqli_close($connection);

?>
