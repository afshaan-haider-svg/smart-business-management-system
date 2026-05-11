<?php
include "../../config/db.php";
include "../../includes/header.php";

$id = $_GET['id'];

$product = mysqli_query($conn,
"SELECT * FROM products WHERE id='$id'");

$row = mysqli_fetch_assoc($product);

$categories = mysqli_query($conn,
"SELECT * FROM categories ORDER BY category_name ASC");

$message = "";

if(isset($_POST['update_product'])){

    $category_id = $_POST['category_id'];
    $product_name = $_POST['product_name'];
    $purchase_price = $_POST['purchase_price'];
    $sale_price = $_POST['sale_price'];
    $stock_qty = $_POST['stock_qty'];
    $low_stock = $_POST['low_stock'];

    $update = "UPDATE products SET
               category_id='$category_id',
               product_name='$product_name',
               purchase_price='$purchase_price',
               sale_price='$sale_price',
               stock_qty='$stock_qty',
               low_stock='$low_stock'
               WHERE id='$id'";

    if(mysqli_query($conn,$update)){
        $message = "Product Updated Successfully!";

        $product = mysqli_query($conn,
        "SELECT * FROM products WHERE id='$id'");

        $row = mysqli_fetch_assoc($product);
    }
}
?>

<div class="topbar">
    <h1>Edit Product</h1>
</div>

<div class="form-box-page">

<?php if($message!=""){ ?>
    <div class="success"><?php echo $message; ?></div>
<?php } ?>

<form method="POST">

<label>Category</label>

<select name="category_id" required>

<?php while($cat=mysqli_fetch_assoc($categories)){ ?>

<option value="<?php echo $cat['id']; ?>"

<?php
if($cat['id']==$row['category_id']){
    echo "selected";
}
?>

>

<?php echo $cat['category_name']; ?>

</option>

<?php } ?>

</select>

<label>Product Name</label>

<input type="text"
name="product_name"
value="<?php echo $row['product_name']; ?>"
required>

<label>Purchase Price</label>

<input type="number"
name="purchase_price"
value="<?php echo $row['purchase_price']; ?>"
required>

<label>Sale Price</label>

<input type="number"
name="sale_price"
value="<?php echo $row['sale_price']; ?>"
required>

<label>Stock Quantity</label>

<input type="number"
name="stock_qty"
value="<?php echo $row['stock_qty']; ?>"
required>

<label>Low Stock Limit</label>

<input type="number"
name="low_stock"
value="<?php echo $row['low_stock']; ?>"
required>

<button type="submit"
name="update_product">
Update Product
</button>

</form>

</div>

<?php include "../../includes/footer.php"; ?>