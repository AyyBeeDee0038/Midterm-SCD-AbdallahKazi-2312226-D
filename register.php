<?php
include 'db_connect.php';
session_start();

if (isset($_SESSION['user'])) {
    header("Location: movies.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $conn->real_escape_string($_POST['password']);

    $check = "SELECT id FROM users WHERE username='$username' LIMIT 1";
    $result = $conn->query($check);

    if ($result && $result->num_rows > 0) {
        $error = "Username already exists.";
    } else {
        $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
        if ($conn->query($sql) === TRUE) {
            $success = "Account created successfully. You may now <a href='index.php'>login</a>.";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Movie System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <h2>Admin Registration</h2>

        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php" class="auth-form">
            <div class="auth-field">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" required>
            </div>

            <div class="auth-field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>

            <button class="btn" type="submit">Register</button>
        </form>

        <div class="auth-link">
            Already registered? <a href="index.php">Login here</a>
        </div>
    </div>
</body>
</html>
