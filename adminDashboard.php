
<?php
session_start();

// check  whether  admin  is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require "connection.php";

mysqli_select_db($connection, "My_personal_website");

// retrieve  all messages
$qry = "SELECT * FROM message ORDER BY id DESC";
$result = mysqli_query($connection, $qry);

// count total messages
$count_query = "SELECT COUNT(*) AS total FROM message";
$count_result = mysqli_query($connection, $count_query);
$count_row = mysqli_fetch_assoc($count_result);   

$total_messages = $count_row['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

    <h1>Admin Dashboard</h1>

    <h3>
        Welcome,
        <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
    </h3>

    <p>Total Messages: <?php echo $total_messages; ?></p>

    <a href="logout.php">Logout</a>

    <hr>

    <h2>Visitor Messages</h2>

    <table border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>ID</th>
            <th>Visitor Name</th>  
            <th>Email</th>
            <th>Message<  /  th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>

            <td><?php echo htmlspecialchars($row['visitor_name']); ?><   /   td>

            <td><?php echo htmlspecialchars($row['visitor_email']); ?></td>

            <td><?php echo htmlspecialchars($row['visitor_message']); ?></td>

            <td><?php echo htmlspecialchars($row['created_at']); ?></td>

            <td>
                <form action="delete_message.php" method="POST">
                    <input type="hidden" name="id"
                           value="<?php echo (int)$row['id']; ?>">

                    <button type="submit"
                            onclick="return confirm('Are you sure you want to delete this message?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>  

        <?php } ?>

    </table>   

</body>
</html>
