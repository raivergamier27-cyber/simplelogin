<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$items = json_decode(file_get_contents("items.json"), true);
$user_items = array_filter($items, fn($i) => $i['user_id'] == $_SESSION['user_id']);
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container" style="width: 700px;">
<h2>Hello, <?php echo $_SESSION['username']; ?></h2>

<a href="add.php"><button style="background:#00c853;">Add Item</button></a>
<a href="logout.php"><button style="background:#ff1744;">Logout</button></a>

<h3>Your Items</h3>

<table>
<tr>
    <th>Item Name</th>
    <th>Actions</th>
</tr>

<?php foreach ($user_items as $i): ?>
<tr>
    <td><?php echo $i['name']; ?></td>
    <td class="action-btn">
        <a href="edit.php?id=<?= $i['id'] ?>">Edit</a>
        <a href="delete.php?id=<?= $i['id'] ?>">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

</div>
</body>
</html>
