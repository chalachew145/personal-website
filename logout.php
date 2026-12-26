
<?php   

session_start();

// remove all  session  variables
session_unset();

// destroy the  admin session
session_destroy();

// redirect to login page
header("Location: login.php");
exit();

?>   
