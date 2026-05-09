<?php
include '../config/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/admin_login.php");
    exit;
}

$orders = $conn->query("
SELECT orders.*, users.name, users.email
FROM orders
JOIN users ON orders.user_id = users.id
ORDER BY orders.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Orders</title>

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

        .status{
            padding:8px 15px;
            border-radius:20px;
            color:white;
            font-size:14px;
        }

        .pending{
            background:orange;
        }

        .completed{
            background:green;
        }

        .btn{
            padding:8px 12px;
            background:green;
            color:white;
            border:none;
            border-radius:6px;
            cursor:pointer;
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

    <h1>Customer Orders</h1>

    <br>

    <table class="table">

        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php while($row = $orders->fetch_assoc()){ ?>

        <tr>

            <td>#<?php echo $row['id']; ?></td>

            <td><?php echo $row['name']; ?></td>

            <td><?php echo $row['email']; ?></td>

            <td>₱<?php echo $row['total']; ?></td>

            <td>
                <?php if($row['status'] == 'Completed'){ ?>
                    <span class="status completed">Completed</span>
                <?php } else { ?>
                    <span class="status pending">Pending</span>
                <?php } ?>
            </td>

            <td><?php echo $row['created_at']; ?></td>

            <td>

                <a class="btn"
                href="update_order.php?id=<?php echo $row['id']; ?>">
                    Mark Complete
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>