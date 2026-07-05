<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
include '../includes/db.php';

if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $image = $_FILES['image']['name'];

    // Upload the image to the 'images' folder
    move_uploaded_file($_FILES['image']['tmp_name'], "../images/$image");

    // Insert product details into the database
    $stmt = $conn->prepare("INSERT INTO products (name, price, description, image) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $price, $description, $image]);

    echo "Product added successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>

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
            background:linear-gradient(135deg,#050505,#111111,#1a1a1a);
            padding:40px 20px;
        }

        .container{
            width:100%;
            max-width:650px;
            background:rgba(24,24,24,.95);
            border:1px solid rgba(255,255,255,.08);
            border-radius:20px;
            padding:40px;
            box-shadow:0 20px 50px rgba(0,0,0,.6);
        }

        h2{
            text-align:center;
            color:#fff;
            font-size:32px;
            margin-bottom:30px;
            font-weight:600;
        }

        form{
            display:flex;
            flex-direction:column;
        }

        label{
            color:#d6d6d6;
            margin-bottom:8px;
            font-weight:500;
        }

        input,
        textarea{
            width:100%;
            padding:14px;
            margin-bottom:22px;
            background:#1f1f1f;
            border:1px solid #333;
            border-radius:10px;
            color:#fff;
            font-size:15px;
            transition:.3s;
        }

        input:focus,
        textarea:focus{
            outline:none;
            border-color:#7c5cff;
            box-shadow:0 0 12px rgba(124,92,255,.35);
        }

        textarea{
            min-height:130px;
            resize:vertical;
        }

        input[type="file"]{
            padding:12px;
            cursor:pointer;
        }

        input[type="file"]::file-selector-button{
            background:#5b3df5;
            color:#fff;
            border:none;
            padding:10px 18px;
            border-radius:8px;
            cursor:pointer;
            margin-right:15px;
        }

        input[type="file"]::file-selector-button:hover{
            background:#7c5cff;
        }

        button{
            padding:15px;
            border:none;
            border-radius:10px;
            background:linear-gradient(135deg,#7c5cff,#5b3df5);
            color:#fff;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
            transition:.3s;
        }

        button:hover{
            transform:translateY(-2px);
            box-shadow:0 15px 30px rgba(124,92,255,.4);
        }

        .back-link{
            text-align:center;
            margin-top:25px;
        }

        .back-link a{
            text-decoration:none;
            color:#7c5cff;
            font-weight:500;
            transition:.3s;
        }

        .back-link a:hover{
            color:#9a84ff;
        }

        @media(max-width:768px){

            .container{
                padding:30px 25px;
            }

            h2{
                font-size:28px;
            }

        }

    </style>

</head>

<body>

<div class="container">

    <h2>Add Product</h2>

    <form method="POST" enctype="multipart/form-data">

        <label for="name">Product Name</label>
        <input
            type="text"
            name="name"
            id="name"
            placeholder="Enter product name"
            required
        >

        <label for="price">Price</label>
        <input
            type="number"
            step="0.01"
            name="price"
            id="price"
            placeholder="Enter product price"
            required
        >

        <label for="description">Description</label>
        <textarea
            name="description"
            id="description"
            placeholder="Enter product description"
            required
        ></textarea>

        <label for="image">Product Image</label>
        <input
            type="file"
            name="image"
            id="image"
            required
        >

        <button type="submit" name="add_product">
            Add Product
        </button>

    </form>

    <div class="back-link">
        <a href="manage_products.php">Back to Manage Products</a>
    </div>

</div>

</body>
</html>

