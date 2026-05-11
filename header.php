<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Business Automation System</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>BAS</h2>

<ul>
    <li><a href="../../dashboard.php">Dashboard</a></li>

    <li><a href="../../modules/customers/view_customers.php">Customers</a></li>

    <li><a href="../../modules/products/view_products.php">Products</a></li>

    <li><a href="../../modules/products/view_categories.php">Categories</a></li>

    <li><a href="../../modules/invoices/view_invoices.php">Invoices</a></li>

    <li><a href="../../modules/expenses/view_expenses.php">Expenses</a></li>

    
</ul>
</div>

<div class="main-content">