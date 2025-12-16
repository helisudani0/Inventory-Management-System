<?php
include 'db.php';
$conn->query("DELETE FROM products WHERE id=".$_GET['id']);
header("Location: index.php");
