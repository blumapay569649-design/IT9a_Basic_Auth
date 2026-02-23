<?php
session_start();

$error = "";
$message = "";

if (isset($_GET['error']) && $_GET['error'] == 'denied') {
    $error = "Access Denied! Please log in first.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $remember = isset($_POST['remember']); // Check if box is ticked

    if (!empty($name) && !empty($email)) {
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;

        // If 'Remember Me' is checked, cookie lasts 30 days. 
        // If not, it lasts until the browser is closed (0).
        $expiry = $remember ? time() + (86400 * 30) : 0;
        setcookie("user_name", $name, $expiry, "/");

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Both fields are required!";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
    <h2>Login</h2>
    <?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
    
    <form method="POST" action="form.php">
        Name: <input type="text" name="name"><br><br>
        Email: <input type="email" name="email"><br><br>
        
        <input type="checkbox" name="remember" id="remember">
        <label for="remember">Remember Me</label><br><br>
        
        <button type="submit">Login</button>
    </form>
</body>
</html>