
<link rel="stylesheet" href="CSS/admin.css">

<div class="form-admin">
<form class="product-form" method="POST" action="insert.php" enctype="multipart/form-data">

    <h2> إضافة منتج جديد</h2>

    <input type="text" name="name" placeholder="اسم المنتج" required>
    <br><br>
    <input  type="number" name="price" placeholder="السعر" required>
<br><br>
    <input type="file" name="image" required>
<br><br>
    <button type="submit">💾 حفظ المنتج</button>

</form>


</div>