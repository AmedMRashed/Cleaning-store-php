<?php include('header.php'); ?>
<?php include('../db.php'); ?>

<h2>📦 المنتجات</h2>

<table class="table">

<?php
$result = $conn->query("SELECT * FROM products");

while($row = $result->fetch_assoc()){
?>

<tr>
    <td><?= $row['name'] ?></td>
    <td><?= $row['price'] ?> جنيه</td>

    <td>
        <img src="uploads/<?= $row['image'] ?>" class="img">
    </td>

    <td>
        <a class="edit" href="edit.php?id=<?= $row['id'] ?>"> تعديل ✏️</a>
        <a class="delete" href="delete.php?id=<?= $row['id'] ?>">🗑  حذف</a>
    </td>
</tr>

<?php } ?>

</table>

<?php include('footer.php'); ?>