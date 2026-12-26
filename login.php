


<?php
session_start();
require "connection.php";

mysqli_select_db($connection, "My_personal_website");

$error = "";   

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // find  administrator  by username
    $qry = "SELECT * FROM Admin WHERE username = ?";

    $stmt  = mysqli_prepare($connection, $qry);

    mysqli_stmt_bind_param($stmt, "s", $username);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {

            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_username'] = $row['username'];

            header("Location: adminDashboard.php");
            exit();

        } else {
            $error = "Incorrect username or password!";
        }

    } else {
        $error = "Incorrect username or password!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
</head>
<body>

    <h2>Administrator Login</h2>

    <form method="POST" action="">

        <label>Username:</label><br>
        <input type="text" name  = "username" required>
        <br><br>

        <label>Password:<   / label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit" name="login">Login</button>

    </form>

    <p style="color:red;">
        <?php echo htmlspecialchars($error); ?>
    </p>

</body>   
</html>

