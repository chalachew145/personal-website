

<?php
session_start();

// check  admin authentication
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require "connection.php";

mysqli_select_db($connection, "My_personal_website");

// check  whether message id was submitted
if (isset($_POST['id'])) {

    $id  =  (int) $_POST['id'];

    // delete message using its id
    $qry = "DELETE FROM Message  WHERE id = ?";

    $stmt = mysqli_prepare($connection, $qry);

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {

        header("Location: adminDashboard.php");
        exit();

    } else {
        echo "Error deleting message: " . mysqli_error($connection);
    }

    mysqli_stmt_close($stmt);

} else {
    echo "Invalid request!";
}

mysqli_close($connection);
?>
