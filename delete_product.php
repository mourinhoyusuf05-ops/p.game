<?php
require_once 'db.php';
$getproductid = $_GET['id'];

$sql = "DELETE FROM product WHERE id = $getproductid";
if ($conn->query($sql) === TRUE) {
    header("Location: product_list.php");
} else {
    echo "Error deleting record: " . $conn->error;
}
$conn->close();