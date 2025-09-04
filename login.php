<?php
session_start();
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;

}

$error = '';
if (isset($_GET['error'])) {
    $error = $_GET['error'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Login Multi User</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form action="admin.php" method="post">
            <label for="username">Id:</label>
            <input type="text" name="username" id="username" required />

             <label for="username">Username:</label>
            <input type="text" name="username" id="username" required />

             <label for="username">Email:</label>
            <input type="text" name="username" id="username" required />

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required />
            <button a href="admin.php">login</button>
        </form>
    </div>
</body>
</html>