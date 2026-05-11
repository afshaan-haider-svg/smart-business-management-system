<?php

include "../../config/db.php";

require_once __DIR__ . "/../../assets/vendor/dompdf/vendor/autoload.php";

use Dompdf\Dompdf;

$id = $_GET['id'];


/* INVOICE */
$invoice_query = mysqli_query($conn, "
    SELECT invoices.*, customers.customer_name, customers.phone, customers.address
    FROM invoices
    LEFT JOIN customers ON invoices.customer_id = customers.id
    WHERE invoices.id='$id'
");

$invoice = mysqli_fetch_assoc($invoice_query);

if (!$invoice) {
    die("Invoice not found.");
}

/* ITEMS */
$items_query = mysqli_query($conn, "
    SELECT invoice_items.*, products.product_name
    FROM invoice_items
    LEFT JOIN products ON invoice_items.product_id = products.id
    WHERE invoice_items.invoice_id='$id'
");

/* HTML */
$html = '
<!DOCTYPE html>
<html>
<head>
<style>
body {
    font-family: DejaVu Sans, sans-serif;
    color: #111827;
}
h1 {
    text-align: center;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th {
    background: #0f172a;
    color: white;
}
th, td {
    border: 1px solid #ddd;
    padding: 10px;
}
.total-box {
    margin-top: 25px;
    text-align: right;
}
</style>
</head>
<body>

<h1>Business Automation System</h1>
<h2>Invoice #'.$invoice['id'].'</h2>

<p>
<b>Customer:</b> '.$invoice['customer_name'].'<br>
<b>Phone:</b> '.$invoice['phone'].'<br>
<b>Address:</b> '.$invoice['address'].'<br>
<b>Date:</b> '.$invoice['invoice_date'].'
</p>

<table>
<tr>
<th>Product</th>
<th>Qty</th>
<th>Price</th>
<th>Total</th>
</tr>
';

while($item = mysqli_fetch_assoc($items_query)) {
    $html .= '
    <tr>
        <td>'.$item['product_name'].'</td>
        <td>'.$item['quantity'].'</td>
        <td>PKR '.number_format($item['price']).'</td>
        <td>PKR '.number_format($item['total']).'</td>
    </tr>';
}

$html .= '
</table>

<div class="total-box">
    <h3>Grand Total: PKR '.number_format($invoice['grand_total']).'</h3>
    <h3>Paid: PKR '.number_format($invoice['paid_amount']).'</h3>
    <h3>Balance: PKR '.number_format($invoice['remaining_balance']).'</h3>
</div>

</body>
</html>
';

/* PDF */
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper("A4", "portrait");
$dompdf->render();

$dompdf->stream("invoice_".$invoice['id'].".pdf", ["Attachment" => true]);

?>