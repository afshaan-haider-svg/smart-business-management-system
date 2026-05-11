<?php
include "../../config/db.php";
include "../../includes/header.php";

$message = "";

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");

if (isset($_POST['save_product'])) {

    $category_id = $_POST['category_id'];
    $product_name = $_POST['product_name'];
    $purchase_price = $_POST['purchase_price'];
    $sale_price = $_POST['sale_price'];
    $stock_qty = $_POST['stock_qty'];
    $low_stock = $_POST['low_stock'];

    $query = "INSERT INTO products(category_id, product_name, purchase_price, sale_price, stock_qty, low_stock)
              VALUES('$category_id', '$product_name', '$purchase_price', '$sale_price', '$stock_qty', '$low_stock')";

    if (mysqli_query($conn, $query)) {
        $message = "Product added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<div class="topbar">
    <h1>Add Product</h1>
    <a href="view_products.php" class="btn-add">View Products</a>
</div>

<div class="form-box-page">

    <?php if ($message != "") { ?>
        <div class="success"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST">

        <label>Category</label>
        <select name="category_id" required>
            <option value="">Select Category</option>

            <?php while ($cat = mysqli_fetch_assoc($categories)) { ?>
                <option value="<?php echo $cat['id']; ?>">
                    <?php echo $cat['category_name']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Product Name</label>
        <input type="text" name="product_name" required>

        <label>Purchase Price</label>
        <input type="number" name="purchase_price" value="0" required>

        <label>Sale Price</label>
        <input type="number" name="sale_price" value="0" required>

        <label>Opening Stock Quantity</label>
        <input type="number" name="stock_qty" value="0" required>

        <label>Low Stock Limit</label>
        <input type="number" name="low_stock" value="5" required>

        <button type="submit" name="save_product">Save Product</button>

    </form>

</div>

<?php include "../../includes/footer.php"; ?>