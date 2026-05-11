<?php
include "../../config/db.php";
include "../../includes/header.php";

$message = "";

if (isset($_POST['save_category'])) {

    $category_name = $_POST['category_name'];

    $query = "INSERT INTO categories(category_name)
              VALUES('$category_name')";

    if (mysqli_query($conn, $query)) {
        $message = "Category Added Successfully!";
    }
}
?>

<div class="topbar">
    <h1>Add Category</h1>
</div>

<div class="form-box-page">

    <?php if($message!=""){ ?>
        <div class="success"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST">

        <label>Category Name</label>

        <input type="text"
        name="category_name"
        required>

        <button type="submit"
        name="save_category">
            Save Category
        </button>

    </form>
</div>

<?php include "../../includes/footer.php"; ?>