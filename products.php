<?php
include '../config/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/admin_login.php");
    exit;
}

$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Products</title>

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

        .main{
            margin-left:230px;
            padding:30px;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
        }

        .btn{
            padding:10px 15px;
            background:#2563eb;
            color:white;
            text-decoration:none;
            border-radius:8px;
        }

        .table{
            width:100%;
            background:white;
            border-collapse:collapse;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }

        .table th{
            background:#2563eb;
            color:white;
            padding:15px;
        }

        .table td{
            padding:15px;
            border-bottom:1px solid #ddd;
            text-align:center;
        }

        .table img{
            width:60px;
            border-radius:10px;
        }

        .btn-edit{
            background:green;
            padding:8px 12px;
            color:white;
            border-radius:6px;
            text-decoration:none;
        }

        .btn-delete{
            background:red;
            padding:8px 12px;
            color:white;
            border-radius:6px;
            text-decoration:none;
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

    <div class="topbar">

        <h1>Products</h1>

        <a class="btn" href="add_product.php">
            + Add Product
        </a>

    </div>

    <table class="table">

        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Action</th>
        </tr>

        <?php while($row = $products->fetch_assoc()){ ?>

        <tr>

            <td><?php echo $row['id']; ?></td>

            <td>
                <img src="../uploads/<?php echo $row['image']; ?>">
            </td>

            <td><?php echo $row['name']; ?></td>

            <td>₱<?php echo $row['price']; ?></td>

            <td><?php echo $row['stock']; ?></td>

            <td>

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

    </table>

</div>

</body>
</html>