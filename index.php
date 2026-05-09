<?php
include 'config/db.php';

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

$search = isset($_GET['search']) ? $_GET['search'] : '';

$result = $conn->query("
SELECT * FROM products
WHERE name LIKE '%$search%'
OR category LIKE '%$search%'
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link rel="stylesheet" href="css/style.css">

    <style>

        body{
            background:#f1f5f9;
            margin:0;
            font-family:Arial;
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
            transition:0.3s;
        }

        .sidebar a:hover{
            background:#2563eb;
        }

        /* MAIN */
        .main{
            margin-left:230px;
            padding:30px;
        }

        .topbar{
            background:white;
            padding:20px;
            border-radius:15px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            margin-bottom:30px;
        }

        /* MODERN SEARCH */
        .search-box{
            margin-top:15px;
            display:flex;
            gap:10px;
            align-items:center;
            flex-wrap:wrap;
        }

        .search-box input{
            padding:12px 15px;
            width:320px;
            border:1px solid #d1d5db;
            border-radius:12px;
            outline:none;
            font-size:14px;
            transition:0.3s;
            background:white;
        }

        .search-box input:focus{
            border-color:#2563eb;
            box-shadow:0 0 8px rgba(37,99,235,0.3);
        }

        .search-btn{
            padding:12px 18px;
            background:linear-gradient(135deg,#2563eb,#1e40af);
            color:white;
            border:none;
            border-radius:12px;
            cursor:pointer;
            font-weight:600;
            font-size:14px;
            transition:0.3s;
        }

        .search-btn:hover{
            transform:translateY(-2px);
            box-shadow:0 6px 14px rgba(37,99,235,0.4);
        }

        /* PRODUCT GRID */
        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:20px;
        }

        .card{
            background:white;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
        }

        .card img{
            width:100%;
            height:220px;
            object-fit:cover;
        }

        .card-body{
            padding:15px;
        }

        .btn{
            display:inline-block;
            padding:10px 15px;
            background:#2563eb;
            color:white;
            text-decoration:none;
            border-radius:8px;
        }

    </style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <h2>ONLINE STORE</h2>

    <a href="index.php">Dashboard</a>
    <a href="cart.php">My Cart</a>
    <a href="my_orders.php">My Orders</a>

    <?php if(isset($_SESSION['user'])){ ?>

        <a href="auth/logout.php">Logout</a>

    <?php } else { ?>

        <a href="auth/login.php">Login</a>
        <a href="auth/register.php">Register</a>

    <?php } ?>

</div>

<!-- MAIN -->
<div class="main">

    <div class="topbar">

        <h1>
            Welcome 
            <?php
            if(isset($_SESSION['user'])){
                echo $_SESSION['user']['name'];
            }else{
                echo "Guest";
            }
            ?>
        </h1>

        <p>Browse and buy products easily.</p>

        <!-- MODERN SEARCH BAR -->
        <form method="GET" class="search-box">

            <input type="text"
            name="search"
            placeholder="Search products or category..."
            value="<?php echo $search; ?>">

            <button class="search-btn" type="submit">
                🔍 Search
            </button>

        </form>

    </div>

    <h2>Latest Products</h2>

    <br>

    <div class="grid">

        <?php while($row = $result->fetch_assoc()){ ?>

        <div class="card">

            <img src="uploads/<?php echo $row['image']; ?>">

            <div class="card-body">

                <h3><?php echo $row['name']; ?></h3>

                <p>₱<?php echo $row['price']; ?></p>

                <p style="color:gray;">
                    Category: <?php echo $row['category']; ?>
                </p>

                <br>

                <a class="btn"
                href="product.php?id=<?php echo $row['id']; ?>">
                    View Product
                </a>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

</body>
</html>