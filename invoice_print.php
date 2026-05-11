<?php
include "../../config/db.php";

$id = $_GET['id'];

$invoice_query = mysqli_query($conn, "
    SELECT invoices.*, customers.customer_name, customers.phone, customers.address
    FROM invoices
    LEFT JOIN customers ON invoices.customer_id = customers.id
    WHERE invoices.id='$id'
");

$invoice = mysqli_fetch_assoc($invoice_query);

$items_query = mysqli_query($conn, "
    SELECT invoice_items.*, products.product_name
    FROM invoice_items
    LEFT JOIN products ON invoice_items.product_id = products.id
    WHERE invoice_items.invoice_id='$id'
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice Print</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }

        .invoice-box {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .invoice-header h1 {
            color: #0f172a;
        }

        .company-info {
            text-align: right;
            color: #334155;
        }

        .customer-info {
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        th {
            background: #0f172a;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

.totals {
    width: 100%;
    margin-top: 15px;
}


.totals {
    width: 100%;
    margin-top: 15px;
}

.totals div {
    display: grid;
    grid-template-columns: 1fr 180px;
    padding: 9px 0;
    font-size: 16px;
    border-bottom: 1px solid #e2e8f0;
}

.totals span:first-child {
    text-align: left;
    padding-left: 15px;
}

.totals span:last-child {
    min-width: 320px;
    text-align: left;
}

.grand {
    font-weight: bold;
    font-size: 20px;
    border-top: 2px solid #0f172a;
    border-bottom: none !important;
    margin-top: 10px;
    padding-top: 12px !important;
}


        .print-btn {
            margin-top: 25px;
            text-align: center;
        }

        .print-btn button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .print-btn {
                display: none;
            }

            .invoice-box {
                box-shadow: none;
                border-radius: 0;
            }
        }
    </style>
</head>

<body>

<div class="invoice-box">

    <div class="invoice-header">
        <div>
            <h1>INVOICE</h1>
            <p>Invoice No: #<?php echo $invoice['id']; ?></p>
            <p>Date: <?php echo $invoice['invoice_date']; ?></p>
        </div>

        <div class="company-info">
            <h2>Business Automation System</h2>
            <p>Your Company Name</p>
            <p>Phone: 0300-0000000</p>
            <p>Email: info@company.com</p>
        </div>
    </div>

    <div class="customer-info">
        <h3>Bill To:</h3>
        <p><b>Name:</b> <?php echo $invoice['customer_name']; ?></p>
        <p><b>Phone:</b> <?php echo $invoice['phone']; ?></p>
        <p><b>Address:</b> <?php echo $invoice['address']; ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>
            <?php while($item = mysqli_fetch_assoc($items_query)) { ?>
            <tr>
                <td><?php echo $item['product_name']; ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td>PKR <?php echo number_format($item['price']); ?></td>
                <td>PKR <?php echo number_format($item['total']); ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="totals">
        <div>
            <span>Subtotal:</span>
            <span>PKR <?php echo number_format($invoice['subtotal']); ?></span>
        </div>

        <div>
            <span>Discount:</span>
            <span>PKR <?php echo number_format($invoice['discount']); ?></span>
        </div>

        <div>
            <span>Paid:</span>
            <span>PKR <?php echo number_format($invoice['paid_amount']); ?></span>
        </div>

        <div>
            <span>Balance:</span>
            <span>PKR <?php echo number_format($invoice['remaining_balance']); ?></span>
        </div>

        <div class="grand">
            <span>Grand Total:</span>
            <span>PKR <?php echo number_format($invoice['grand_total']); ?></span>
        </div>
    </div>

    <div class="print-btn">
        <button onclick="window.print()">Print Invoice</button>
    </div>

</div>

</body>
</html>