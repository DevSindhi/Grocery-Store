<?php include 'db_connection.php';
$result = mysqli_query($conn, "SELECT * FROM products WHERE category='vegetables'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vegetables - GroceryHub</title>

    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: #e8f5e9;
            color: #2c3e50;
            text-align: center;
        }

        .header {
            background: #388e3c;
            color: white;
            padding: 15px;
            font-size: 1.8em;
            font-weight: bold;
        }

        .navbar {
            display: flex;
            justify-content: center;
            background: #2e7d32;
            padding: 10px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            font-size: 1.1em;
            transition: 0.3s;
        }

        .navbar a:hover {
            background: #1b5e20;
            border-radius: 5px;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px;
            max-width: 1200px;
            margin: auto;
        }

        .product {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            transition: transform 0.3s;
        }

        .product:hover {
            transform: scale(1.05);
        }

        .product img {
            width: 100%;
            height: 200px;
            border-radius: 10px;
            object-fit: cover;
        }

        .product form {
            margin-top: 10px;
        }

        .quantity {
            width: 50px;
            text-align: center;
            margin-right: 10px;
        }

        .add-to-cart {
            padding: 10px;
            background: #2e7d32;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .add-to-cart:hover {
            background: #1b5e20;
        }

        .cart-button {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #2e7d32;
            color: white;
            padding: 15px 20px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 1.2em;
            font-weight: bold;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }

        .cart-button:hover {
            background: #1b5e20;
        }

        .footer {
            background: #2c3e50;
            color: white;
            padding: 15px;
            margin-top: 20px;
            font-size: 1em;
        }
    </style>
</head>

<body>

<div class="header">Fresh Vegetables</div>

<div class="navbar">
    <a href="index.php">Home</a>
    <a href="fruits.php">Fruits</a>
    <a href="dairy.php">Dairy</a>
    <a href="bakery.php">Bakery</a>
</div>

<div class="container">

<?php while($row = mysqli_fetch_assoc($result)): ?>

    <div class="product">
        <img src="./images/vegetables/<?= $row['image'] ?>" alt="<?= $row['name'] ?>">
        <h3><?= $row['name'] ?></h3>
        <p>₹<?= $row['price'] ?>/kg</p>

        <input type="number" class="quantity" value="1" min="1" id="qty<?= $row['id'] ?>">

        <button class="add-to-cart"
                data-name="<?= $row['name'] ?>"
                data-price="<?= $row['price'] ?>"
                data-id="qty<?= $row['id'] ?>">
            Add to Cart
        </button>
    </div>

<?php endwhile; ?>

</div>

<a href="cart.php" class="cart-button">🛒 View Cart</a>

<div class="footer">
    &copy; 2025 GroceryHub. All rights reserved.
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){

    $(".add-to-cart").click(function(){

        let name = $(this).data("name");
        let price = $(this).data("price");
        let qtyId = $(this).data("id");

        let quantity = $("#" + qtyId).val();

        if(quantity <= 0){
            alert("Enter valid quantity");
            return;
        }

        $.ajax({
            url: "ajax.php",
            type: "POST",
            data: {
                action: "addToCart",
                name: name,
                price: price,
                quantity: quantity
            },
            success: function(result){
                if(result == "success"){
                    alert("Product Added to Cart!");
                } else {
                    alert("Error!");
                }
            }
        });

    });

});
</script>

</body>
</html>