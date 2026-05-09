<?php
include '../config/db.php';

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $result = $conn->query("
        SELECT * FROM users 
        WHERE email='$email' 
        AND password='$password'
        AND role='admin'
    ");

    if($result && $result->num_rows > 0){

        $admin = $result->fetch_assoc();
        $_SESSION['admin'] = $admin;

        header("Location: ../admin/dashboard.php");
        exit;

    }else{
        echo "<script>alert('Invalid Admin Login');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>

    <style>

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:Arial;
            background:linear-gradient(135deg,#111827,#2563eb);
        }

        .form-box{
            width:380px;
            background:white;
            padding:30px;
            border-radius:18px;
            box-shadow:0 10px 30px rgba(0,0,0,0.25);
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }

        input{
            width:100%;
            padding:12px;
            margin-top:12px;
            border:1px solid #ccc;
            border-radius:10px;
        }

        input:focus{
            border-color:#2563eb;
            outline:none;
        }

        .btn{
            width:100%;
            padding:12px;
            margin-top:18px;
            background:#2563eb;
            color:white;
            border:none;
            border-radius:10px;
            cursor:pointer;
            font-weight:bold;
        }

    </style>

</head>

<body>

<div class="form-box">

    <h2>Admin Login</h2>

    <form method="POST">

        <input type="email" name="email" placeholder="Admin Email" required>

        <input type="password" name="password" placeholder="Password" required>

        <button class="btn" name="login">Login</button>

    </form>

</div>

</body>
</html>