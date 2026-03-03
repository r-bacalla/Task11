<?php
require 'config.php';

$stmt = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*$stmt = $pdo->query("SELECT * FROM users INNER JOIN orders on users.users_id = orders.orders_id");
$joinedusers = $stmt->fetchAll(PDO::FETCH_ASSOC)*/
?>