<?php
require 'insert.php';
require 'update.php';
require 'delete.php';
require 'select.php';

?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple PDO CRUD</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 40px;
        }

        /* ===== LAYOUT ===== */
        .main-layout {
            display: flex;
            gap: 40px;
            align-items: flex-start;
        }

        .card {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .form-section {
            flex: 1;
        }

        .user-list {
            flex: 1.3;
        }

        /* ===== FORM ===== */
        form {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        form label {
            font-weight: bold;
            margin-bottom: 1px;
        }

        form input {
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            width: 30%;
        }

        form input:focus {
            border-color: #007bff;
            outline: none;
        }

        button {
            padding: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            background: #007bff;
            color: white;
        }

        button:hover {
            background: #0056b3;
        }

        .btn-cancel {
            padding: 6px 12px;
            border: none;
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: all 0.3s ease;
            width: 75px;
            display: flex;
            justify-content: center;
            align-items: center;
            
        }

        .btn-cancel:hover {
            background-color: #842029;
            color: #ffffff;
        }
        .btn-small {
            padding: 6px 12px;
            font-size: 14px;
            width: 100px;
        }

        /* ===== TABLE ===== */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        table th {
            background: #f1f1f1;
        }

        table tr:hover {
            background: #f9f9f9;
        }

        /* ===== ACTION BUTTONS ===== */
        .actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s ease;
            display: inline-block;
        }

        .edit-btn {
            background: #28a745;
            color: white;
        }

        .edit-btn:hover {
            background: #218838;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
        }

        .delete-btn:hover {
            background: #c82333;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 900px) {
            .main-layout {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>


<h2>Simple PDO CRUD</h2>
<?php

// CHECK IF EDIT MODE
$editUser = null;

if (isset($_GET['edit'])) {
 $users_id = $_GET['edit'];
 $stmt = $pdo->prepare("SELECT * FROM users WHERE users_id = ?");
 $stmt->execute([$users_id]);

 $editUser = $stmt->fetch(PDO::FETCH_ASSOC);

}

?>

<!-- ADD / UPDATE FORM -->
<h3><?= $editUser ? 'Update User' : 'Add User' ?></h3>
    <form method="POST">
        <?php if (!empty($editUser)): ?>
            <input type="hidden" name="users_id" value="<?= $editUser['users_id'] ?>">
                <?php endif; ?>
                    <label>Name:</label>
                        <input type="text" name="name" value="<?= !empty($editUser) ? $editUser['name'] : '' ?>" required><br>
                            <label>Email:</label>
                                <input type="email" name="email" value="<?= !empty($editUser) ? $editUser['email'] : '' ?>" required><br>
                                    <label>Product:</label>
                                        <input type="text" name="product" placeholder="Product" required><br>
                                            <label>Amount:</label>
                                                <input type="number" step="0.01" name="amount" placeholder="Amount" required><br>

 <!-- Submit buttons -->
 <?php if (!empty($editUser)): ?>
    <button type="submit" name="update" class="btn-small">Update</button>
    <a href="landing.php" class="btn-cancel">Cancel</a>
 <?php else: ?>
    <button type="submit" name="add" class="btn-small">Add</button>
 <?php endif; ?>
</form>
<hr>

<!-- USER TABLE -->
<h3>User List</h3>
    <table border ="1" cellpadding="10">
 <tr>
    <th>users_id</th>
    <th>Name</th>
    <th>Email</th>
    <th>Action</th>
 </tr>
 <?php foreach ($users as $user): ?>
 <tr>
    <td><?= $user['users_id'] ?></td>
    <td><?= $user['name'] ?></td>
    <td><?= $user['email'] ?></td>
    <td class="actions">
    <a class="btn edit-btn" href="?edit=<?= $user['users_id'] ?>">✏ Edit</a>
    <a class="btn delete-btn" href="?delete=<?= $user['users_id'] ?>" 
       onclick="return confirm('Are you sure you want to delete this user?')">
       🗑 Delete
    </a>
</td>
 </tr>
 <?php endforeach; ?>
</table>
