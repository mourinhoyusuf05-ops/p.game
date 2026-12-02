<?php
    include 'db.php';

    $id = $_GET['id'];

    $sql = "SELECT * FROM product WHERE id = $id";
    $query = mysqli_query($conn, $sql);

    // Cek data error
    if (mysqli_error($conn)) {
        die("Error: " . mysqli_error($conn));
    }

    $product = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ngedit produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Ngedit produk</h1>
        <form action="edit_product.php?id=<?php echo $product['id'] ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $product['id'] ?>">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?php echo $product['name'] ?>" required>

            <label for="description">Description:</label>
            <textarea id="description" name="description" required><?php echo $product['description'] ?></textarea>

            <label for="price">Price:</label>
            <input type="number" name="price" value="<?php echo $product['price'] ?>" required>

        
            <label for="image">Image (Optional):</label>
            <input type="file" name="image" id="image">
            <p>Current Image: <img src="uploads/<?php echo $product['image'] ?>" width="100px" ></p>

            <button type="submit" name="update">Update produk baru</button>
        </form>
    </div>
</body>
</html>