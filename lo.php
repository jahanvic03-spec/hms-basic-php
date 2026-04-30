<?php
session_start();
session_destroy();

// Delete the cookie
setcookie("user_email", "", time() - 3600, "/");

header("Location: user_login.php");
exit();
