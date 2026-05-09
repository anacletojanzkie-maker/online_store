<?php
include '../config/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/admin_login.php");
    exit;
}

$users = $conn->query("
SELECT * FROM users
WHERE role='user'
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>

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

        .badge{
            padding:8px 15px;
            background:green;
            color:white;
            border-radius:20px;
            font-size:13px;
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

    <h1>Registered Users</h1>

    <br>

    <table class="table">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Status</th>
            <th>Created</th>
        </tr>

        <?php while($row = $users->fetch_assoc()){ ?>

        <tr>

            <td><?php echo $row['id']; ?></td>

            <td><?php echo $row['name']; ?></td>

            <td><?php echo $row['email']; ?></td>

            <td><span class="badge">Active</span></td>

            <td><?php echo $row['created_at']; ?></td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>