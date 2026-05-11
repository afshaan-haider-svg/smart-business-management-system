<?php
include "../../config/db.php";
include "../../includes/header.php";

$search = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];

    $query = "SELECT * FROM customers
              WHERE customer_name LIKE '%$search%'
              OR phone LIKE '%$search%'
              OR address LIKE '%$search%'
              ORDER BY id DESC";
} else {
    $query = "SELECT * FROM customers ORDER BY id DESC";
}

$result = mysqli_query($conn, $query);
?>

<div class="topbar">
    <h1>Customers</h1>
    <a href="add_customer.php" class="btn-add">+ Add Customer</a>
</div>

<div class="search-box">
    <form method="GET">
        <input type="text"
               name="search"
               placeholder="Search by name, phone or address"
               value="<?php echo $search; ?>">

        <button type="submit">Search</button>

        <a href="view_customers.php" class="btn-reset">Reset</a>
    </form>
</div>

<div class="table-box">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer Name</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Balance</th>
                <th>Created Date</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['customer_name']; ?></td>
                    <td><?php echo $row['phone']; ?></td>
                    <td><?php echo $row['address']; ?></td>
                    <td>PKR <?php echo number_format($row['balance']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>

                    <td class="action-buttons">
                        <a class="btn-edit"
                           href="edit_customer.php?id=<?php echo $row['id']; ?>">
                            Edit
                        </a>

                        <a class="btn-delete"
                           href="delete_customer.php?id=<?php echo $row['id']; ?>"
                           onclick="return confirm('Delete this customer?')">
                            Delete
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include "../../includes/footer.php"; ?>