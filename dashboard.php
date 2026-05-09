<?php
include '../config/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/admin_login.php");
    exit;
}

/* TOTAL PRODUCTS */
$products = $conn->query("SELECT COUNT(*) as total FROM products");
$totalProducts = $products->fetch_assoc()['total'];

/* TOTAL ORDERS */
$orders = $conn->query("SELECT COUNT(*) as total FROM orders");
$totalOrders = $orders->fetch_assoc()['total'];

/* TOTAL USERS */
$users = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='user'");
$totalUsers = $users->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:#f1f5f9;
        }

        /* SIDEBAR */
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

        /* MAIN */
        .main{
            margin-left:230px;
            padding:30px;
        }

        h1{
            margin-bottom:20px;
        }

        /* CARDS */
        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:15px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
        }

        .card h2{
            font-size:28px;
            margin-bottom:10px;
        }

        .card p{
            color:gray;
        }

        .blue{
            border-left:5px solid #2563eb;
        }

        .green{
            border-left:5px solid #16a34a;
        }

        .orange{
            border-left:5px solid #f59e0b;
        }

    </style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <h2>ADMIN PANEL</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="products.php">Products</a>
    <a href="add_product.php">Add Product</a>
    <a href="orders.php">Orders</a>
    <a href="users.php">Users</a>
    <a href="../auth/logout.php">Logout</a>

</div>

<!-- MAIN -->
<div class="main">

    <h1>Dashboard Overview</h1>

    <div class="cards">

        <!-- PRODUCTS -->
        <div class="card blue">
            <h2><?php echo $totalProducts; ?></h2>
            <p>Total Products</p>
        </div>

        <!-- ORDERS -->
        <div class="card orange">
            <h2><?php echo $totalOrders; ?></h2>
            <p>Total Orders</p>
        </div>

        <!-- USERS -->
        <div class="card green">
            <h2><?php echo $totalUsers; ?></h2>
            <p>Total Users</p>
        </div>

    </div>

</div>

</body>
</html>