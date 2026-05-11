<?php
include "../../config/db.php";
include "../../includes/header.php";

$result = mysqli_query($conn,
"SELECT * FROM categories ORDER BY id DESC");
?>

<div class="topbar">

    <h1>Categories</h1>

    <a href="add_category.php"
    class="btn-add">
        + Add Category
    </a>

</div>

<div class="table-box">

<table>

    <thead>
        <tr>
            <th>ID</th>
            <th>Category Name</th>
            <th>Created Date</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>

        <?php while($row=mysqli_fetch_assoc($result)){ ?>

        <tr>

            <td><?php echo $row['id']; ?></td>

            <td><?php echo $row['category_name']; ?></td>

            <td><?php echo $row['created_at']; ?></td>

<td class="action-buttons">

<a class="btn-edit"
href="edit_product.php?id=<?php echo $row['id']; ?>">
Edit
</a>

<a class="btn-delete"
href="delete_product.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this product?')">
Delete
</a>

</td> 

        </tr>

        <?php } ?>

    </tbody>

</table>

</div>

<?php include "../../includes/footer.php"; ?>