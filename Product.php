<?php
require_once 'db.php';
$name = $_POST['name'];
$category_id = $_POST['category_id'];
$description = $_POST['description'];
$price = $_POST['price'];
$image_file = $_FILES['image']['name'];
$picture = $_FILES['image']['tmp_name'];

move_uploaded_file($picture, 'uploads/' . $image_file);

$sql = "INSERT INTO product (name, category_id, description, price, image) VALUES (?,?,?,?,?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sisis", $name, $category_id, $description, $price, $image_file);

if ($stmt->execute()) {
    echo "<script>
    alert('Tambah Produk Berhasil')
    location.href = 'product_list.php';
    </script>";
} else {
    echo "<script>
    alert('Tambah Produk Gagal');
    loaction.href = 'product_list.php';
    </script>";
}

$stmt->close();
$conn->close();