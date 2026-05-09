<?php
include 'config/db.php';

if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

$orders = $conn->query("
SELECT * FROM orders
WHERE user_id='$user_id'
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders</title>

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
        }

        .table th,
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

    </style>

</head>

<body>

<div class="sidebar">

    <h2>ONLINE STORE</h2>

    <a href="index.php">Dashboard</a>
    <a href="cart.php">My Cart</a>
    <a href="my_orders.php">My Orders</a>
    <a href="auth/logout.php">Logout</a>

</div>

<div class="main">

    <h1>My Orders</h1>

    <br>

    <table class="table">

        <tr>
            <th>Order ID</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
        </tr>

        <?php while($row = $orders->fetch_assoc()){ ?>

        <tr>

            <td>
                #<?php echo $row['id']; ?>
            </td>

            <td>
                ₱<?php echo $row['total']; ?>
            </td>

            <td>

                <?php
                $status = strtolower($row['status']);

                if($status == 'completed'){
                    echo "<span class='status completed'>Completed</span>";
                }else{
                    echo "<span class='status pending'>Pending</span>";
                }
                ?>

            </td>

            <td>
                <?php echo $row['created_at']; ?>
            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>