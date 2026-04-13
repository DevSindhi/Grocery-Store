<?php
session_start();
include 'db_connection.php'; // Database connection

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "You must be logged in to place an order.";
    exit;
}

$user_id = $_SESSION['user_id'];

// FETCH CART ITEMS
$user_id = mysqli_real_escape_string($conn, $user_id);

$sql = "SELECT * FROM cart WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $sql);

// Convert to array (so your frontend stays SAME)
$cart_items = [];

while ($row = mysqli_fetch_assoc($result)) {
    $cart_items[] = $row;
}

// CALCULATE TOTAL
$total_price = 0;
foreach ($cart_items as $item) {
    $total_price += $item['price'] * $item['quantity'];
}

// FORM SUBMIT
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));

    if ($total_price > 0) {

        $insert_query = "INSERT INTO orders (user_id, name, address, total_price) 
                         VALUES ('$user_id', '$name', '$address', '$total_price')";

        if (mysqli_query($conn, $insert_query)) {

            // CLEAR CART
            mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'");

            header("Location: orders.php");
            exit;

        } else {
            echo "Error: " . mysqli_error($conn);
        }

    } else {
        echo "Cart is empty!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: #f4f9f4;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 20px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            margin-top: 30px;
        }

        h2{
            color: #27ae60; 
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        th {
            background: #27ae60;
            color: white;
        }
        .checkout-form input {
            width: 95%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .btn {
            background: #f39c12;
            color: white;
            padding: 10px 20px;
            font-size: 1.2em;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            width: 100%;
        }
        .btn:hover {
            background: #d78d0d;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Checkout</h2>
    <h3>Order Summary</h3>
    <table>
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
        </tr>
        <?php foreach ($cart_items as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td>₹<?php echo number_format($row['price'] * $row['quantity'], 2); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <h3>Total: ₹<?php echo number_format($total_price, 2); ?></h3>

    <h3>Billing Details</h3>
    <form method="POST" class="checkout-form">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="text" name="address" placeholder="Full Address" required>
        <button type="submit" class="btn">Place Order</button>
    </form>
</div>

</body>
</html>
