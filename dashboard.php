<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "config/db.php";

/* COUNTS */
$customer_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM customers"));
$product_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM products"));
$invoice_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM invoices"));

/* TOTAL SALES */
$sales_query = mysqli_query($conn, "SELECT SUM(grand_total) AS total_sales FROM invoices");
$sales_data = mysqli_fetch_assoc($sales_query);
$total_sales = $sales_data['total_sales'] ?? 0;

/* TOTAL EXPENSES */
$expense_query = mysqli_query($conn,
"SELECT SUM(expense_amount) AS total_expense FROM expenses");

$expense_data = mysqli_fetch_assoc($expense_query);

$total_expense = $expense_data['total_expense'] ?? 0;

/* NET PROFIT */
$net_profit = $total_sales - $total_expense;

/* LOW STOCK */
$low_stock = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM products WHERE stock_qty <= low_stock")
);

/* MONTHLY SALES */
$monthly_sales = mysqli_query($conn, "
    SELECT MONTH(invoice_date) AS month_number,
           MONTHNAME(invoice_date) AS month_name,
           SUM(grand_total) AS total
    FROM invoices
    GROUP BY MONTH(invoice_date), MONTHNAME(invoice_date)
    ORDER BY MONTH(invoice_date)
");

$months = [];
$sales = [];

while ($row = mysqli_fetch_assoc($monthly_sales)) {
    $months[] = $row['month_name'];
    $sales[] = $row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="sidebar">

    <h2>BAS</h2>

    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>

        <li>
            <a href="modules/customers/view_customers.php">
                Customers
            </a>
        </li>

        <li>
            <a href="modules/products/view_products.php">
                Products
            </a>
        </li>

        <li>
            <a href="modules/products/view_categories.php">
                Categories
            </a>
        </li>

        <li>
            <a href="modules/invoices/view_invoices.php">
                Invoices
            </a>
        </li>

        <li>
            <a href="modules/expenses/view_expenses.php">
                Expenses
            </a>
        </li>

        <li>
            <a href="logout.php">
                Logout
            </a>
        </li>

    </ul>

</div>

<div class="main-content">

    <div class="topbar">

        <h1>Dashboard</h1>

        <div class="user-info">
            Welcome, <?php echo $_SESSION['user_name']; ?>
        </div>

    </div>

    <div class="cards">

        <div class="card">
            <h3>Total Customers</h3>
            <p><?php echo $customer_count; ?></p>
        </div>

        <div class="card">
            <h3>Total Products</h3>
            <p><?php echo $product_count; ?></p>
        </div>

        <div class="card">
            <h3>Total Invoices</h3>
            <p><?php echo $invoice_count; ?></p>
        </div>

        <div class="card">
            <h3>Total Sales</h3>
            <p>PKR <?php echo number_format($total_sales); ?></p>
        </div>

        <div class="card">
            <h3>Total Expenses</h3>
            <p>PKR <?php echo number_format($total_expense); ?></p>
        </div>

        <div class="card">
            <h3>Net Profit</h3>
            <p>PKR <?php echo number_format($net_profit); ?></p>
        </div>

        <div class="card">
            <h3>Low Stock Items</h3>
            <p><?php echo $low_stock; ?></p>
        </div>

    </div>

    <div class="chart-box">

        <h2>Monthly Sales Analytics</h2>

        <canvas id="salesChart"></canvas>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('salesChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: <?php echo json_encode($months); ?>,

        datasets: [{

            label: 'Monthly Sales',

            data: <?php echo json_encode($sales); ?>,

            borderWidth: 1

        }]
    },

    options: {

        responsive: true,

        scales: {

            y: {
                beginAtZero: true
            }
        }
    }
});

</script>

</body>
</html>