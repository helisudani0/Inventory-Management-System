<?php
include 'db.php';

if(isset($_POST['submit'])){
    $conn->query("INSERT INTO products (product_name, category, quantity, price)
    VALUES ('$_POST[name]', '$_POST[category]', '$_POST[quantity]', '$_POST[price]')");
    header("Location: index.php");
}
?>

<link rel="stylesheet" href="style.css">

<div class="form-card">
<h2>Add Product</h2>

<form method="POST">
    <div class="form-group">
        <label>Product Name</label>
        <input type="text" name="name" required>
    </div>

    <div class="form-group">
        <label>Category</label>
        <input type="text" name="category" required>
    </div>

    <div class="form-group">
        <label>Quantity</label>
        <input type="number" name="quantity" required>
    </div>

    <div class="form-group">
        <label>Price</label>
        <input type="number" step="0.01" name="price" required>
    </div>

    <button class="submit-btn" name="submit">Save Product</button>
</form>
</div>
