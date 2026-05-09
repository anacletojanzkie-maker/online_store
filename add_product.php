<?php
include '../config/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/admin_login.php");
    exit;
}

if(isset($_POST['add'])){

    $name = $_POST['name'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if(!is_dir("../uploads")){
        mkdir("../uploads");
    }

    move_uploaded_file($tmp, "../uploads/".$image);

    $conn->query("
        INSERT INTO products(name,description,category,price,stock,image)
        VALUES('$name','$description','$category','$price','$stock','$image')
    ");

    echo "<script>
    alert('Product Added Successfully');
    window.location='products.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:#f1f5f9;
        }

        .sidebar{
            width:230px;
            height:100vh;
            background:#111827;
            position:fixed;
            left:0;
            top:0;
            padding-top:20px;
        }

        .sidebar h2{
            color:white;
            text-align:center;
            margin-bottom:30px;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:15px 25px;
        }

        .sidebar a:hover{
            background:#2563eb;
        }

        /* CENTER LAYOUT FIX */
        .main{
            margin-left:230px;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .form-box{
            width:450px;
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }

        .form-box h1{
            text-align:center;
            margin-bottom:20px;
        }

        input, textarea{
            width:100%;
            padding:12px;
            margin-top:10px;
            border:1px solid #ccc;
            border-radius:8px;
            outline:none;
        }

        textarea{
            resize:none;
            height:80px;
        }

        .btn{
            margin-top:15px;
            padding:12px;
            background:#2563eb;
            color:white;
            border:none;
            border-radius:8px;
            cursor:pointer;
            width:100%;
            font-size:16px;
        }

        .btn:hover{
            background:#1e40af;
        }

    </style>

</head>

<body>

<div class="sidebar">

    <h2>ADMIN PANEL</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="products.php">Products</a>
    <a href="add_product.php">Add Product</a>
    <a href="orders.php">Orders</a>
    <a href="users.php">Users</a>
    <a href="../auth/logout.php">Logout</a>

</div>

<div class="main">

    <div class="form-box">

        <h1>Add Product</h1>

        <form method="POST" enctype="multipart/form-data">

            <input type="text" name="name" placeholder="Product Name" required>

            <textarea name="description" placeholder="Description"></textarea>

            <input type="text" name="category" placeholder="Category" required>

            <input type="number" step="0.01" name="price" placeholder="Price" required>

            <input type="number" name="stock" placeholder="Stock" required>

            <input type="file" name="image" required>

            <button class="btn" name="add">Add Product</button>

        </form>

    </div>

</div>

</body>
</html>