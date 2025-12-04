<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$items = json_decode(file_get_contents("items.json"), true);
$id = $_GET['id'];

foreach ($items as $i) {
    if ($i['id'] == $id) $item = $i;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($items as &$i) {
        if ($i['id'] == $id) {
            $i['name'] = $_POST['name'];
        }
    }

    file_put_contents("items.json", json_encode($items, JSON_PRETTY_PRINT));
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Item</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Edit Item</h2>

<form method="POST">
    <input name="name" value="<?php echo $item['name']; ?>" required>
    <button>Save</button>
</form>

<a href="dashboard.php">Back</a>
</div>

</body>
</html>
