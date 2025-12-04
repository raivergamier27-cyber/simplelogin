<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$items = json_decode(file_get_contents("items.json"), true);
$id = $_GET['id'];

$items = array_filter($items, fn($i) => $i['id'] != $id);

file_put_contents("items.json", json_encode($items, JSON_PRETTY_PRINT));
header("Location: dashboard.php");
exit;
?>
