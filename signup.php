<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file = 'users.json';
    $users = json_decode(file_get_contents($file), true);

    $newUser = [
        "id" => time(),
        "username" => $_POST['username'],
        "password" => password_hash($_POST['password'], PASSWORD_DEFAULT)
    ];

    foreach ($users as $u) {
        if ($u['username'] === $_POST['username']) {
            die("Username already exists!");
        }
    }

    $users[] = $newUser;
    file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));
    header("Location: login.php?signup=success");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Signup</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Create Account</h2>

<form method="POST">
    <input name="username" placeholder="Username" required>
    <input name="password" type="password" placeholder="Password" required>
    <button type="submit">Signup</button>
</form>

<a href="login.php">Already have an account?</a>
</div>

</body>
</html>
