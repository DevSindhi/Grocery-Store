<?php
session_start();
include 'db_connection.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ADD TO CART
if (isset($_POST['add_to_cart'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $query = "INSERT INTO cart (user_id, name, price, quantity) VALUES ('$user_id', '$name', '$price', '$quantity')";
    mysqli_query($conn, $query);
}

// UPDATE QUANTITY
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $quantity = $_POST['quantity'];

    $query = "UPDATE cart SET quantity='$quantity' WHERE id='$id' AND user_id='$user_id'";
    mysqli_query($conn, $query);
}

// DELETE ITEM
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $query = "DELETE FROM cart WHERE id='$id' AND user_id='$user_id'";
    mysqli_query($conn, $query);
}

// FETCH CART
$query = "SELECT * FROM cart WHERE user_id='$user_id'";
$result = mysqli_query($conn, $query);

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'headerscript.php'; ?>
    <meta charset="UTF-8">
    <title>Shopping Cart</title>
    <style>
        /* Same styling as you already have */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f9f4;
            text-align: center;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 20px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            margin-top: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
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
        tr:nth-child(even) {
            background: #f2f2f2;
        }
        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-remove {
            background: #e74c3c;
            color: white;
        }
        .btn:hover {
            opacity: 0.8;
        }
        .checkout-btn {
            background: #f39c12;
            color: white;
            padding: 10px 20px;
            font-size: 1.2em;
            margin: 20px auto;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            display: block;
            width: 50%;
        }
    </style> 
</head>
<body>
    <div class="container">
    <h2 style="margin:1.5rem 0;">Shopping Cart</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <tr>
                <th>Product Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>

            <?php while ($item = mysqli_fetch_assoc($result)): 
                $sub = $item['price'] * $item['quantity'];
                $total += $sub;
            ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td>₹<?= number_format($item['price'], 2) ?></td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                            <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1">
                            <button name="update" class="btn" type="submit" style="background-color:#048bda;color:white;  margin:5px;">Update</button>
                        </form>
                    </td>

                    <td>₹<?= number_format($sub, 2) ?></td>

                    <td>
                        <a href="cart.php?delete=<?= $item['id'] ?>" 
                           class="btn btn-remove" style="text-decoration:none;"
                           onclick="return confirm('Remove item ?')">
                           Remove
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>

        </table>

        <h3 style="margin:1.5rem 0;">Total: ₹<?= number_format($total, 2) ?></h3>

        <button class="checkout-btn" onclick="window.location.href='checkout.php'">
            Proceed to Checkout
        </button>

        <?php else: ?>
            <p>Your cart is empty. <a href="index.php">Continue Shopping</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
