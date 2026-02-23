<?php
session_start();

if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
    header("Location: form.php?error=denied");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
    
    <p>
        <?php if(isset($_COOKIE['user_name'])): ?>
            <strong>Cookie Status:</strong> The browser remembers you as "<?php echo htmlspecialchars($_COOKIE['user_name']); ?>".
        <?php else: ?>
            <strong>Cookie Status:</strong> No persistent cookie found.
        <?php endif; ?>
    </p>

    <a href="logout.php">Logout</a>
</body>
</html>