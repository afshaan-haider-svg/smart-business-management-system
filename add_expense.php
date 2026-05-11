<?php
include "../../config/db.php";
include "../../includes/header.php";

$message = "";

if(isset($_POST['save_expense'])){

    $expense_title = $_POST['expense_title'];
    $expense_amount = $_POST['expense_amount'];
    $expense_category = $_POST['expense_category'];
    $expense_date = $_POST['expense_date'];
    $notes = $_POST['notes'];

    $query = "INSERT INTO expenses(
              expense_title,
              expense_amount,
              expense_category,
              expense_date,
              notes
              )

              VALUES(
              '$expense_title',
              '$expense_amount',
              '$expense_category',
              '$expense_date',
              '$notes'
              )";

    if(mysqli_query($conn,$query)){
        $message = "Expense Added Successfully!";
    }
}
?>

<div class="topbar">

    <h1>Add Expense</h1>

    <a href="view_expenses.php"
    class="btn-add">
        View Expenses
    </a>

</div>

<div class="form-box-page">

<?php if($message!=""){ ?>
    <div class="success">
        <?php echo $message; ?>
    </div>
<?php } ?>

<form method="POST">

<label>Expense Title</label>

<input type="text"
name="expense_title"
required>

<label>Expense Amount</label>

<input type="number"
name="expense_amount"
required>

<label>Expense Category</label>

<select name="expense_category" required>

<option value="">Select Category</option>

<option>Electricity</option>
<option>Salary</option>
<option>Transport</option>
<option>Maintenance</option>
<option>Office Expense</option>
<option>Fuel</option>
<option>Internet</option>

</select>

<label>Expense Date</label>

<input type="date"
name="expense_date"
required>

<label>Notes</label>

<textarea name="notes"></textarea>

<button type="submit"
name="save_expense">
Save Expense
</button>

</form>

</div>

<?php include "../../includes/footer.php"; ?>