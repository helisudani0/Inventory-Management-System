<?php
include 'db.php';

/* -------------------------
   SEARCH & FILTER LOGIC
--------------------------*/
$q = $_GET['q'] ?? '';

$sql = "SELECT * FROM products 
        WHERE product_name LIKE '%$q%' 
        OR category LIKE '%$q%'";
$result = $conn->query($sql);

/* -------------------------
   DASHBOARD ANALYTICS
--------------------------*/
$stats = $conn->query("
SELECT 
    COUNT(*) AS total_products,
    SUM(quantity) AS total_stock,
    SUM(quantity * price) AS inventory_value,
    SUM(CASE WHEN quantity < 5 THEN 1 ELSE 0 END) AS low_stock_items
FROM products
")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory Monitoring & Control Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- HEADER -->
<div class="header">
    Inventory Monitoring & Control Dashboard
</div>

<div class="container">

    <!-- ANALYTICS CARDS -->
    <div class="stats">
        <div class="card">
            <h3>Total Products</h3>
            <p><?= $stats['total_products'] ?? 0 ?></p>
        </div>
        <div class="card">
            <h3>Total Stock Units</h3>
            <p><?= $stats['total_stock'] ?? 0 ?></p>
        </div>
        <div class="card">
            <h3>Low Stock Items</h3>
            <p><?= $stats['low_stock_items'] ?? 0 ?></p>
        </div>
        <div class="card">
            <h3>Inventory Value</h3>
            <p>₹<?= number_format($stats['inventory_value'] ?? 0, 2) ?></p>
        </div>
    </div>

    <!-- TOP BAR -->
    <div class="top-bar">
        <h2>Inventory Overview</h2>
        <a href="add.php" class="add-btn">+ Add Product</a>
    </div>

    <!-- SEARCH BAR -->
    <form method="GET" class="search-bar" style="margin-bottom:20px;">
        <input 
            type="text" 
            name="q" 
            placeholder="Search by product or category"
            value="<?= htmlspecialchars($q) ?>"
            style="padding:10px;width:300px;border-radius:6px;border:1px solid #d1d5db;"
        >
        <button 
            type="submit"
            style="padding:10px 16px;border:none;border-radius:6px;background:#2563eb;color:white;cursor:pointer;"
        >
            Search
        </button>
    </form>

    <!-- INVENTORY TABLE -->
    <table>
        <tr>
            <th>Product</th>
            <th>Category</th>
            <th>Stock</th>
            <th>Price</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php if($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>

                <?php
                /* -------------------------
                   INVENTORY STATE MACHINE
                --------------------------*/
                if ($row['quantity'] == 0) {
                    $status = "Out of Stock";
                    $class = "low";
                } elseif ($row['quantity'] < 5) {
                    $status = "Critical";
                    $class = "low";
                } else {
                    $status = "Healthy";
                    $class = "ok";
                }
                ?>

                <tr>
                    <td><?= htmlspecialchars($row['product_name']) ?></td>
                    <td><?= htmlspecialchars($row['category']) ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td>₹<?= number_format($row['price'], 2) ?></td>
                    <td>
                        <span class="badge <?= $class ?>">
                            <?= $status ?>
                        </span>
                    </td>
                    <td class="action">
                        <a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="delete">Delete</a>
                    </td>
                </tr>

            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" style="text-align:center;padding:20px;">
                    No products found.
                </td>
            </tr>
        <?php endif; ?>
    </table>

</div>
</body>
</html>
