<?php
$conn = mysqli_connect("localhost", "root", "", "axoria");

$id = $_POST['id'];
$name = $_POST['name'];
$price = $_POST['price'];
$category = $_POST['category'];
$description = $_POST['description'];

if($_FILES['image']['name']!=""){
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp,"uploads/$image");

    $query = "UPDATE products SET name='$name',price='$price',
    category='$category',description='$description',image='$image' WHERE id=$id";
}else{
    $query = "UPDATE products SET name='$name',price='$price',
    category='$category',description='$description' WHERE id=$id";
}

mysqli_query($conn,$query);
header("location:view_products.php");
?>