<?php
require 'config/db.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM shops WHERE id = ?");
$stmt->execute([$id]);
$shop = $stmt->fetch(PDO::FETCH_ASSOC);

if (isset($_POST['submit'])) {
    $shop_name  = $_POST['shop_name'];
    $owner_name = $_POST['owner_name'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];

    $sql = "UPDATE shops
            SET shop_name=?, owner_name=?, email=?, phone=?
            WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$shop_name, $owner_name, $email, $phone, $id]);

    header("Location: shop_list.php");
}
?>

<h2>Edit Shop</h2>

<form method="POST">
    <input type="text" name="shop_name" value="<?= $shop['shop_name'] ?>" required><br><br>
    <input type="text" name="owner_name" value="<?= $shop['owner_name'] ?>" required><br><br>
    <input type="email" name="email" value="<?= $shop['email'] ?>"><br><br>
    <input type="text" name="phone" value="<?= $shop['phone'] ?>"><br><br>

    <button type="submit" name="submit">Update Shop</button>
</form>
