<?php
require 'config.php';

// Fetch users and their orders
$sql = "SELECT users.users_id, users.name, users.email, orders.product, orders.amount
        FROM users
        LEFT JOIN orders ON users.users_id = orders.users_id
        ORDER BY users.users_id";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Track processed users so we don’t repeat forms
$processed = [];

foreach ($results as $row) {
    $uid = $row['users_id'];

    if (!in_array($uid, $processed)) {
        echo "<div style='margin-bottom:20px; padding:10px; border:1px solid #ccc;'>";
        echo "<p><strong>Name:</strong> " . $row['name'] . "</p>";
        echo "<p><strong>Email:</strong> " . $row['email'] . "</p>";
        echo "<p><strong>Products:</strong></p><ul>";

        // List all products for this user
        foreach ($results as $r) {
            if ($r['users_id'] == $uid && $r['product'] != null) {
                echo "<li>" . $r['product'] . " - Amount: " . $r['amount'] . "</li>";
            }
        }
        echo "</ul>";

        // Update form
    }
}
?>