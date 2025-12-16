<?php
include 'db.php';
$id = $_GET['id'];

if(isset($_POST['update'])){
    $conn->query("UPDATE products SET
        product_name='$_POST[name]',
        category='$_POST[category]',
        quantity='$_POST[quantity]',
        price='$_POST[price]'
        WHERE id=$id");
    header("Location: index.php");
}

$row = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
?>

<link rel="stylesheet" href="style.css">

<div class="form-card">
<h2>Edit Product</h2>

<form method="POST">
    <div class="form-group">
        <label>Product Name</label>
        <input type="text" name="name" value="<?= $row['product_name'] ?>">
    </div>

    <div class="form-group">
        <label>Category</label>
        <input type="text" name="category" value="<?= $row['category'] ?>">
    </div>

    <div class="form-group">
        <label>Quantity</label>
        <input type="number" name="quantity" value="<?= $row['quantity'] ?>">
    </div>

    <div class="form-group">
        <label>Price</label>
        <input type="number" step="0.01" name="price" value="<?= $row['price'] ?>">
    </div>

    <button class="submit-btn" name="update">Update Product</button>
</form>
</div>
