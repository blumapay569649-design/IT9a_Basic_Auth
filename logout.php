<?php
session_start();
session_destroy();

if (isset($_COOKIE['user_name'])) {
    setcookie("user_name", "", time() - 3600, "/");
}

header("Location: form.php?message=logged_out");
exit();