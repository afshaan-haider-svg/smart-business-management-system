<?php
include "../../config/db.php";
include "../../includes/header.php";

$result = mysqli_query($conn,
"SELECT * FROM expenses ORDER BY id DESC");

/* TOTAL */

$total_query = mysqli_query($conn,
"SELECT SUM(expense_amount) AS total_expense
 FROM expenses");

$total_data = mysqli_fetch_assoc($total_query);

$total_expense = $total_data['total_expense'];

if($total_expense==""){
    $total_expense = 0;
}
?>

<div class="topbar">

<h1>Expenses</h1>

<a href="add_expense.php"
class="btn-add">
+ Add Expense
</a>

</div>

<div class="cards">

<div class="card">

<h3>Total Expenses</h3>

<p>
PKR <?php echo number_format($total_expense); ?>
</p>

</div>

</div>

<div class="table-box">

<table>

<thead>

<tr>

<th>ID</th>
<th>Title</th>
<th>Amount</th>
<th>Category</th>
<th>Date</th>
<th>Notes</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['expense_title']; ?></td>

<td>
PKR <?php echo number_format($row['expense_amount']); ?>
</td>

<td><?php echo $row['expense_category']; ?></td>

<td><?php echo $row['expense_date']; ?></td>

<td><?php echo $row['notes']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<?php include "../../includes/footer.php"; ?>