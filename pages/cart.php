<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

$user_id = $_SESSION['user_id'];

/* Add to Cart */
if (isset($_POST['add_to_cart'])) {

    $product_id = $_POST['product_id'];

    $stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);

    if ($stmt->rowCount() > 0) {

        $stmt = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);

    } else {

        $stmt = $conn->prepare("INSERT INTO cart(user_id, product_id, quantity) VALUES(?,?,1)");
        $stmt->execute([$user_id, $product_id]);

    }

    header("Location: cart.php");
    exit();
}

/* Update Quantity */

if (isset($_POST['update_quantity'])) {

    $cart_id = $_POST['cart_id'];
    $quantity = max(1, (int)$_POST['quantity']);

    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$quantity, $cart_id, $user_id]);

    header("Location: cart.php");
    exit();
}

/* Remove Item */

if (isset($_POST['remove_from_cart'])) {

    $cart_id = $_POST['cart_id'];

    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$cart_id, $user_id]);

    header("Location: cart.php");
    exit();
}

/* Fetch Cart */

$stmt = $conn->prepare("
SELECT
cart.id AS cart_id,
products.name,
products.price,
cart.quantity
FROM cart
JOIN products
ON cart.product_id = products.id
WHERE cart.user_id = ?
");

$stmt->execute([$user_id]);

$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_cost = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Shopping Cart</title>

<link rel="stylesheet" href="../css/style.css">

<style>

.cart-container{
    width:90%;
    max-width:1000px;
    margin:40px auto;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#1b1b1b;
    border-radius:10px;
    overflow:hidden;
}

th{
    background:#7c5cff;
    color:#fff;
    padding:15px;
}

td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #333;
    color:#ddd;
}

input[type=number]{
    width:70px;
    padding:8px;
    border-radius:6px;
    border:1px solid #444;
    background:#222;
    color:#fff;
}

button{
    padding:8px 14px;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

.update-btn{
    background:#5b3df5;
    color:white;
}

.remove-btn{
    background:#e63946;
    color:white;
}

.total{
    margin-top:25px;
    text-align:right;
    font-size:22px;
    color:white;
}

.empty{
    text-align:center;
    color:white;
    margin-top:50px;
}

.back-btn{
    display:inline-block;
    margin-top:20px;
    text-decoration:none;
    background:#5b3df5;
    color:white;
    padding:12px 20px;
    border-radius:8px;
}

</style>

</head>

<body>

<div class="cart-container">

<h2 style="text-align:center;color:white;margin-bottom:30px;">
Shopping Cart
</h2>

<?php if(empty($cart_items)): ?>

<div class="empty">

<h3>Your cart is empty.</h3>

<a href="../index.php" class="back-btn">
Continue Shopping
</a>

</div>

<?php else: ?>

<table>

<tr>

<th>Product</th>
<th>Price</th>
<th>Quantity</th>
<th>Subtotal</th>
<th>Update</th>
<th>Remove</th>

</tr>

<?php foreach($cart_items as $item): ?>

<?php
$subtotal = $item['price'] * $item['quantity'];
$total_cost += $subtotal;
?>

<tr>

<td><?= htmlspecialchars($item['name']); ?></td>

<td>$<?= number_format($item['price'],2); ?></td>

<td>

<form method="POST">

<input
type="hidden"
name="cart_id"
value="<?= $item['cart_id']; ?>">

<input
type="number"
name="quantity"
value="<?= $item['quantity']; ?>"
min="1">

</td>

<td>

$<?= number_format($subtotal,2); ?>

</td>

<td>

<button
class="update-btn"
type="submit"
name="update_quantity">

Update

</button>

</form>

</td>

<td>

<form method="POST">

<input
type="hidden"
name="cart_id"
value="<?= $item['cart_id']; ?>">

<button
class="remove-btn"
type="submit"
name="remove_from_cart">

Remove

</button>

</form>

</td>

</tr>

<?php endforeach; ?>

</table>

<div class="total">

<strong>Total : $<?= number_format($total_cost,2); ?></strong>

</div>

<a href="../index.php" class="back-btn">
Continue Shopping
</a>

<?php endif; ?>

</div>

</body>
</html>