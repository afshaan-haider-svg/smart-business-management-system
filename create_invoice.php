<?php
include "../../config/db.php";
include "../../includes/header.php";

$message = "";

$customers = mysqli_query($conn,
"SELECT * FROM customers ORDER BY customer_name ASC");

$products = mysqli_query($conn,
"SELECT * FROM products ORDER BY product_name ASC");

if(isset($_POST['save_invoice'])){

    $customer_id = $_POST['customer_id'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $discount = $_POST['discount'];
    $paid_amount = $_POST['paid_amount'];

    $product_query = mysqli_query($conn,
    "SELECT * FROM products WHERE id='$product_id'");

    $product = mysqli_fetch_assoc($product_query);

    $price = $product['sale_price'];

    $subtotal = $price * $quantity;

    $grand_total = $subtotal - $discount;

    $remaining_balance = $grand_total - $paid_amount;

    $invoice = "INSERT INTO invoices(
                customer_id,
                invoice_date,
                subtotal,
                discount,
                grand_total,
                paid_amount,
                remaining_balance
                )

                VALUES(
                '$customer_id',
                NOW(),
                '$subtotal',
                '$discount',
                '$grand_total',
                '$paid_amount',
                '$remaining_balance'
                )";

    if(mysqli_query($conn,$invoice)){

        $invoice_id = mysqli_insert_id($conn);

        mysqli_query($conn,

        "INSERT INTO invoice_items(
        invoice_id,
        product_id,
        quantity,
        price,
        total
        )

        VALUES(
        '$invoice_id',
        '$product_id',
        '$quantity',
        '$price',
        '$grand_total'
        )"

        );

        $new_stock = $product['stock_qty'] - $quantity;

        mysqli_query($conn,

        "UPDATE products SET
        stock_qty='$new_stock'
        WHERE id='$product_id'"

        );

        $message = "Invoice Created Successfully!";
    }
}
?>

<div class="topbar">
    <h1>Create Invoice</h1>

    <a href="view_invoices.php" class="btn-add">
        View Invoices
    </a>
</div>

<div class="form-box-page">

<?php if($message!=""){ ?>
    <div class="success">
        <?php echo $message; ?>
    </div>
<?php } ?>

<form method="POST">

<label>Customer</label>

<select name="customer_id" required>
    <option value="">Select Customer</option>

    <?php while($customer=mysqli_fetch_assoc($customers)){ ?>
        <option value="<?php echo $customer['id']; ?>">
            <?php echo $customer['customer_name']; ?>
        </option>
    <?php } ?>
</select>

<label>Product</label>

<select name="product_id" required>
    <option value="">Select Product</option>

    <?php while($product=mysqli_fetch_assoc($products)){ ?>
        <option value="<?php echo $product['id']; ?>">
            <?php echo $product['product_name']; ?>
        </option>
    <?php } ?>
</select>

<label>Quantity</label>

<input type="number" name="quantity" required>

<label>Discount</label>

<input type="number" name="discount" value="0" required>

<label>Paid Amount</label>

<input type="number" name="paid_amount" value="0" required>

<button type="submit" name="save_invoice">
    Create Invoice
</button>

</form>

</div>

<?php include "../../includes/footer.php"; ?>