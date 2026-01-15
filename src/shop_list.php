<?php
require 'config/db.php';

$stmt = $pdo->query("SELECT * FROM shops ORDER BY id DESC");
$shops = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Registered Shops</h2>

<a href="shop_create.php">➕ Register New Shop</a>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Shop Name</th>
        <th>Owner</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($shops as $shop): ?>
        <tr>
            <td><?= $shop['id'] ?></td>
            <td><?= $shop['shop_name'] ?></td>
            <td><?= $shop['owner_name'] ?></td>
            <td><?= $shop['email'] ?></td>
            <td><?= $shop['phone'] ?></td>
            <td>
                <a href="shop_edit.php?id=<?= $shop['id'] ?>">Edit</a> |
                <a href="shop_delete.php?id=<?= $shop['id'] ?>">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
