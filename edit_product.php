<?php
require_once('db.php');

$q = mysqli_query($conn, 'SELECT * FROM product WHERE id="'.$_GET['id'].'"');
$product = mysqli_fetch_array($q);

if(isset($_POST['name'])){
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    $image = $product['image'];
    
    if($_FILES['image']['name'] != ""){
        $image = time()."_".$_FILES['image']['name'];
        $tmp_image = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp_image, $image);
    }
    
    if ($product['image'] != "" && $_FILES['image']['name'] != ""){ //jika ada gambar sebelumnya, file lama dihapus supaya tidak menumpuk
        unlink($product['image']);
    }
    
    if ($image != ""){
        $q = mysqli_query($conn, "UPDATE product SET name='$name', description='$description', price='$price', image='$image' WHERE id='".$product['id']."'");
    } else {
        $q = mysqli_query($conn, "UPDATE product SET name='$name', description='$description', price='$price' WHERE id='".$product['id']."'");
    }

    if ($q) {
        $_SESSION['success'] = TRUE;
        header('location: product_list.php');
    } else {
        $_SESSION['error'] = 'Error: '.mysqli_error($db);
        header('location: product_list.php');
    }
}
?>