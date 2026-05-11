<?php
include "../../config/db.php";
include "../../includes/header.php";

$query = "SELECT invoices.*, customers.customer_name
          FROM invoices
          LEFT JOIN customers ON invoices.customer_id = customers.id
          ORDER BY invoices.id DESC";

$result = mysqli_query($conn, $query);
?>

<div class="topbar">
    <h1>Invoices</h1>
    <a href="create_invoice.php" class="btn-add">+ Create Invoice</a>
</div>

<div class="table-box">
    <table>
        <thead>
            <tr>
                <th>Invoice ID</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Total</th>
                <th>Paid</th>
                <th>Balance</th>
                <th>Print</th>
                <th>WhatsApp</th>
                <th>PDF</th>
            </tr>
        </thead>

        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>

                <?php
                $message =
                    "Invoice #".$row['id'].
                    " | Customer: ".$row['customer_name'].
                    " | Total: PKR ".$row['grand_total'].
                    " | Paid: PKR ".$row['paid_amount'].
                    " | Balance: PKR ".$row['remaining_balance'];
                ?>

                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td><?php echo $row['customer_name']; ?></td>
                    <td><?php echo $row['invoice_date']; ?></td>
                    <td>PKR <?php echo number_format($row['grand_total']); ?></td>
                    <td>PKR <?php echo number_format($row['paid_amount']); ?></td>
                    <td>PKR <?php echo number_format($row['remaining_balance']); ?></td>

                    <td>
                        <a class="btn-edit"
                           href="invoice_print.php?id=<?php echo $row['id']; ?>">
                            Print
                        </a>
                    </td>

                    <td>
                        <a class="btn-whatsapp"
                           href="https://wa.me/?text=<?php echo urlencode($message); ?>"
                           target="_blank">
                            WhatsApp
                        </a>
                    </td>

                    <td>
                        <a class="btn-pdf"
                           href="invoice_pdf.php?id=<?php echo $row['id']; ?>">
                            PDF
                        </a>
                    </td>
                </tr>

            <?php } ?>
        </tbody>
    </table>
</div>

<?php include "../../includes/footer.php"; ?>