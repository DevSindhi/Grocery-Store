<?php 
    session_start();
    include 'db_connection.php';

    $action = $_POST['action']; 
    if(!isset($action) && empty($action)){
        die("You cannot access!");
    }   

    if($_POST['action'] == "addToCart"){
        $name = $_POST['name'];
        $price = $_POST['price'];
        $quantity = $_POST['quantity'];
        $user_id = $_SESSION['user_id'];

        if(!isset($_SESSION['user_id'])){
            print_r("Log in to add products to cart");
            exit;
        }

       // Check if product already exists in cart
        $check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id' AND name='$name'");

        if (mysqli_num_rows($check) > 0) {

            // Update quantity
            $update = mysqli_query($conn, "UPDATE cart SET quantity = quantity + $quantity WHERE user_id='$user_id' AND name='$name' ");

            if ($update) {
                echo "success";
            } else {
                echo "error";
            }

        } 
        else {
            // Insert new product
            $insert = mysqli_query($conn, "INSERT INTO cart (user_id, name, price, quantity) VALUES ('$user_id', '$name', '$price', '$quantity') ");

            if ($insert) {
                echo "success";
            } else {
                echo "error";
            }
        }
    }
?>