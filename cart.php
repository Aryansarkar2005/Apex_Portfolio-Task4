<?php
session_start();
include('star_db.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - STAR Collections</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Italiana&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #0d0d0d;
            color: #ffffff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            padding: 0;
        }
        .cart-container {
            max-width: 900px;
            margin: 100px auto 150px;
            padding: 50px 30px;
            background: #151515;
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }
        .cart-icon {
            font-size: 4rem;
            color: #d2b48c;
            margin-bottom: 20px;
        }
        .cart-container h1 {
            font-family: 'Italiana', serif;
            font-size: 3rem;
            color: #d2b48c;
            margin-bottom: 15px;
        }
        .cart-container p {
            color: #888888;
            font-size: 1.1rem;
            margin-bottom: 40px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }
        .start-shopping-btn {
            display: inline-block;
            padding: 14px 36px;
            background: #d2b48c;
            color: #0d0d0d;
            border: none;
            border-radius: 30px;
            font-size: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(210, 180, 140, 0.2);
        }
        .start-shopping-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 35px rgba(210, 180, 140, 0.4);
            background: #e5c79e;
        }
    </style>
</head>
<body>

    <?php include('header.php'); ?>

    <div class="cart-container">
        <div class="cart-icon">🛍️</div>
        <h1>Your Cart is Empty</h1>
        <p>You haven't added any items to your shopping bag yet. Discover our latest arrivals and premium luxury pieces in the shop.</p>
        <a href="shop.php" class="start-shopping-btn">Start Shopping</a>
    </div>

</body>
</html>
