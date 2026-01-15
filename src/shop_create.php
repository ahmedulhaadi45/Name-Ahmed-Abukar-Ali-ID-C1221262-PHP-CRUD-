<?php
require 'config/db.php';

if (isset($_POST['submit'])) {
    $shop_name  = $_POST['shop_name'];
    $owner_name = $_POST['owner_name'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];

    $sql = "INSERT INTO shops (shop_name, owner_name, email, phone)
            VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$shop_name, $owner_name, $email, $phone]);

    header("Location: shop_list.php");
}
?>

<h2>Register Shop</h2>

<form method="POST">
    <input type="text" name="shop_name" placeholder="Shop Name" required><br><br>
    <input type="text" name="owner_name" placeholder="Owner Name" required><br><br>
    <input type="email" name="email" placeholder="Email"><br><br>
    <input type="text" name="phone" placeholder="Phone"><br><br>

    <button type="submit" name="submit">Register Shop</button>
</form>
