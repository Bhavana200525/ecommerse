<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
include '../includes/db.php';
$stmt = $conn->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            background:linear-gradient(135deg,#050505,#111111,#1a1a1a);
            color:white;
            min-height:100vh;
            padding:40px;
        }

        .container{
            width:95%;
            max-width:1300px;
            margin:auto;
            background:rgba(24,24,24,.95);
            border:1px solid rgba(255,255,255,.08);
            border-radius:20px;
            padding:35px;
            box-shadow:0 20px 50px rgba(0,0,0,.6);
        }

        h2{
            text-align:center;
            font-size:32px;
            margin-bottom:30px;
            color:#fff;
        }

        table{
            width:100%;
            border-collapse:collapse;
            overflow:hidden;
            border-radius:15px;
        }

        th{
            background:#7c5cff;
            color:white;
            padding:16px;
            font-size:15px;
            font-weight:600;
        }

        td{
            padding:16px;
            border-bottom:1px solid #2f2f2f;
            text-align:center;
            color:#d6d6d6;
        }

        tr:hover{
            background:#1f1f1f;
        }

        td img{
            width:70px;
            height:70px;
            object-fit:cover;
            border-radius:10px;
        }

        .actions{
            display:flex;
            justify-content:center;
            gap:10px;
        }

        .actions a{
            text-decoration:none;
            padding:8px 16px;
            border-radius:8px;
            color:white;
            transition:.3s;
            font-size:14px;
        }

        .actions a:first-child{
            background:#5b3df5;
        }

        .actions a:last-child{
            background:#dc3545;
        }

        .actions a:hover{
            transform:translateY(-2px);
            opacity:.9;
        }

        .btn-back{
            display:inline-block;
            margin-top:30px;
            padding:12px 24px;
            text-decoration:none;
            background:#5b3df5;
            color:white;
            border-radius:10px;
            transition:.3s;
        }

        .btn-back:hover{
            background:#7c5cff;
        }

        @media(max-width:900px){

            body{
                padding:20px;
            }

            .container{
                overflow-x:auto;
            }

            table{
                min-width:900px;
            }

        }

    </style>

</head>

<body>

<div class="container">

    <h2>Manage Products</h2>

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Description</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($products as $product) : ?>

        <tr>

            <td><?= $product['id']; ?></td>

            <td><?= htmlspecialchars($product['name']); ?></td>

            <td>$<?= number_format($product['price'],2); ?></td>

            <td><?= htmlspecialchars($product['description']); ?></td>

            <td>

                <img src="../images/<?= htmlspecialchars($product['image']); ?>" alt="Product Image">

            </td>

            <td class="actions">

                <a href="edit_product.php?id=<?= $product['id']; ?>">
                    Edit
                </a>

                <a href="delete_product.php?id=<?= $product['id']; ?>" onclick="return confirm('Are you sure you want to delete this product?');">
                    Delete
                </a>

            </td>

        </tr>

        <?php endforeach; ?>

    </table>

    <a href="dashboard.php" class="btn-back">
        Back to Dashboard
    </a>

</div>

</body>
</html>