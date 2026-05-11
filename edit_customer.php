<?php
include "../../config/db.php";
include "../../includes/header.php";

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM customers WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

$message = "";

if (isset($_POST['update_customer'])) {

    $customer_name = $_POST['customer_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $balance = $_POST['balance'];

    $update = "UPDATE customers SET
               customer_name='$customer_name',
               phone='$phone',
               address='$address',
               balance='$balance'
               WHERE id='$id'";

    if (mysqli_query($conn, $update)) {
        $message = "Customer updated successfully!";

        $result = mysqli_query($conn, "SELECT * FROM customers WHERE id='$id'");
        $row = mysqli_fetch_assoc($result);
    }
}
?>

<div class="topbar">
    <h1>Edit Customer</h1>
</div>

<div class="form-box-page">

    <?php if ($message != "") { ?>
        <div class="success"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST">

        <label>Customer Name</label>
        <input type="text" name="customer_name"
        value="<?php echo $row['customer_name']; ?>" required>

        <label>Phone</label>
        <input type="text" name="phone"
        value="<?php echo $row['phone']; ?>">

        <label>Address</label>
        <textarea name="address"><?php echo $row['address']; ?></textarea>

        <label>Balance</label>
        <input type="number" name="balance"
        value="<?php echo $row['balance']; ?>">

        <button type="submit" name="update_customer">
            Update Customer
        </button>

    </form>
</div>

<?php include "../../includes/footer.php"; ?>