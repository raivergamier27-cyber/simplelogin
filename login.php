<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $users = json_decode(file_get_contents("users.json"), true);

    foreach ($users as $u) {
        if ($u['username'] === $_POST['username'] && password_verify($_POST['password'], $u['password'])) {
            $_SESSION['user_id'] = $u['id'];
            $_SESSION['username'] = $u['username'];
            header("Location: dashboard.php");
            exit;
        }
    }

    $error = "Invalid username or password!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Login</h2>

<form method="POST">
    <input name="username" placeholder="Username" required>
    <input name="password" type="password" placeholder="Password" required>
    <button>Login</button>
</form>

<?php if (!empty($error)) echo "<p style='color:red;text-align:center;'>$error</p>"; ?>

<a href="signup.php">Create an account</a>
</div>

</body>
</html>
