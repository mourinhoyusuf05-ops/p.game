<?php
// Include file koneksi ke database
include 'db.php';

// Query untuk mengambil semua data dari tabel products
$sql = "SELECT * FROM product";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
    </head>
<body>
    <a href="product_create.php">Tambah Produk Baru</a>
    <h2>Daftar Produk</h2>
    <table border="1px solid black">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama produk</th>
                <th>Deskripsi produk</th>
                <th>Harga produk</th>
                <th>Gambar produk</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                // Tampilkan data setiap baris
                while ($product = $result->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td><?php echo $product['name']; ?></td>
                        <td><?php echo $product['description']; ?></td>
                        <td><?php echo "Rp. " . number_format($product['price'], 0, ',', '.'); ?></td>
                        <td><img src="uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" width="50px" height="50px"></td>
                        <td>
                            <a href="edit_product_form.php?id=<?php echo $product['id']; ?>">Edit</a> |
                            <a href="delete_product.php?id=<?php echo $product['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">Delete</a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='6'>Tidak ada produk ditemukan.</td></tr>";
            }
            ?>
        </tbody>
    </table>
    
</body>
</html>
<?php
// Tutup koneksi
$conn->close();
?>