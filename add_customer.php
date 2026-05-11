<?php
include "../../config/db.php";
include "../../includes/header.php";

$message = "";

if (isset($_POST['save_customer'])) {
    $customer_name = $_POST['customer_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $balance = $_POST['balance'];

    $query = "INSERT INTO customers (customer_name, phone, address, balance)
              VALUES ('$customer_name', '$phone', '$address', '$balance')";

    if (mysqli_query($conn, $query)) {
        $message = "Customer added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<div class="topbar">
    <h1>Add Customer</h1>
</div>

<div class="form-box-page">

    <?php if ($message != "") { ?>
        <div class="success"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST">

        <label>Customer Name</label>
        <input type="text" name="customer_name" required>

        <label>Phone Number</label>
        <input type="text" name="phone">

        <label>Address</label>
        <textarea name="address"></textarea>

        <label>Opening Balance</label>
        <input type="number" name="balance" value="0">

        <button type="submit" name="save_customer">Save Customer</button>

    </form>
</div>

<?php include "../../includes/footer.php"; ?>