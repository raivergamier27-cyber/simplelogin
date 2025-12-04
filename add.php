<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $items = json_decode(file_get_contents("items.json"), true);

    $items[] = [
        "id" => time(),
        "user_id" => $_SESSION['user_id'],
        "name" => $_POST['name']
    ];

    file_put_contents("items.json", json_encode($items, JSON_PRETTY_PRINT));
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Item</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Add New Item</h2>

<form method="POST">
    <input name="name" placeholder="Item Name" required>
    <button>Add</button>
</form>

<a href="dashboard.php">Back</a>
</div>

</body>
</html>
