<?php
include "../../config/db.php";
include "../../includes/header.php";

$search = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];

    $query = "SELECT products.*, categories.category_name
              FROM products
              LEFT JOIN categories ON products.category_id = categories.id
              WHERE products.product_name LIKE '%$search%'
              OR categories.category_name LIKE '%$search%'
              ORDER BY products.id DESC";
} else {
    $query = "SELECT products.*, categories.category_name
              FROM products
              LEFT JOIN categories ON products.category_id = categories.id
              ORDER BY products.id DESC";
}

$result = mysqli_query($conn, $query);
?>

<div class="topbar">
    <h1>Products</h1>
    <a href="add_product.php" class="btn-add">+ Add Product</a>
</div>

<div class="search-box">
    <form method="GET">
        <input type="text"
               name="search"
               placeholder="Search by product or category"
               value="<?php echo $search; ?>">

        <button type="submit">Search</button>

        <a href="view_products.php" class="btn-reset">Reset</a>
    </form>
</div>

<div class="table-box">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Category</th>
                <th>Product Name</th>
                <th>Purchase Price</th>
                <th>Sale Price</th>
                <th>Stock Qty</th>
                <th>Low Stock</th>
                <th>Created Date</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['category_name']; ?></td>
                    <td><?php echo $row['product_name']; ?></td>
                    <td>PKR <?php echo number_format($row['purchase_price']); ?></td>
                    <td>PKR <?php echo number_format($row['sale_price']); ?></td>

                    <td>
                        <?php echo $row['stock_qty']; ?>

                        <?php if ($row['stock_qty'] <= $row['low_stock']) { ?>
                            <span class="stock-alert">Low</span>
                        <?php } ?>
                    </td>

                    <td><?php echo $row['low_stock']; ?></td>
                    <td><?php echo $row['created_at']; ?></td>

                    <td class="action-buttons">
                        <a class="btn-edit"
                           href="edit_product.php?id=<?php echo $row['id']; ?>">
                            Edit
                        </a>

                        <a class="btn-delete"
                           href="delete_product.php?id=<?php echo $row['id']; ?>"
                           onclick="return confirm('Delete this product?')">
                            Delete
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include "../../includes/footer.php"; ?>