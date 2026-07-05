<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            flex-direction:column;
            background:linear-gradient(135deg,#050505,#111111,#1a1a1a);
            overflow:hidden;
            position:relative;
        }

        body::before{
            content:"";
            position:absolute;
            width:350px;
            height:350px;
            background:#7c5cff33;
            border-radius:50%;
            top:-120px;
            left:-120px;
            filter:blur(70px);
        }

        body::after{
            content:"";
            position:absolute;
            width:280px;
            height:280px;
            background:#00c6ff22;
            border-radius:50%;
            bottom:-100px;
            right:-100px;
            filter:blur(70px);
        }

        .container{
            width:90%;
            max-width:700px;
            background:rgba(24,24,24,.95);
            border:1px solid rgba(255,255,255,.08);
            border-radius:20px;
            padding:45px;
            box-shadow:0 20px 50px rgba(0,0,0,.7);
            text-align:center;
            position:relative;
            z-index:2;
        }

        h2{
            color:#fff;
            font-size:34px;
            margin-bottom:10px;
        }

        .subtitle{
            color:#9f9f9f;
            margin-bottom:40px;
            font-size:15px;
        }

        nav{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
            gap:20px;
        }

        nav a{
            text-decoration:none;
            padding:18px;
            border-radius:14px;
            color:white;
            font-size:16px;
            font-weight:600;
            transition:.3s;
        }

        nav a:hover{
            transform:translateY(-5px);
        }

        .add-product{
            background:linear-gradient(135deg,#7c5cff,#5b3df5);
        }

        .manage-product{
            background:linear-gradient(135deg,#00b4db,#0083b0);
        }

        .logout{
            background:linear-gradient(135deg,#ff4d5a,#d72638);
        }

        .add-product:hover{
            box-shadow:0 15px 30px rgba(124,92,255,.4);
        }

        .manage-product:hover{
            box-shadow:0 15px 30px rgba(0,180,219,.4);
        }

        .logout:hover{
            box-shadow:0 15px 30px rgba(255,77,90,.4);
        }

        footer{
            margin-top:35px;
            color:#9f9f9f;
            font-size:14px;
            z-index:2;
        }

        @media(max-width:600px){

            .container{
                padding:30px 20px;
            }

            h2{
                font-size:28px;
            }

            nav{
                grid-template-columns:1fr;
            }

        }

    </style>

</head>

<body>

<div class="container">

    <h2>Admin Dashboard</h2>

    <p class="subtitle">
        Manage your online store from one place.
    </p>

    <nav>

        <a href="add_product.php" class="add-product">
             Add Product
        </a>

        <a href="manage_products.php" class="manage-product">
             Manage Products
        </a>

        <a href="logout.php" class="logout">
             Logout
        </a>

    </nav>

</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Admin Dashboard</p>
</footer>

</body>
</html>
