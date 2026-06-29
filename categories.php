<?php
session_start();
include('star_db.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - STAR Collections</title>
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
        .categories-hero {
            text-align: center;
            padding: 100px 20px 40px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .categories-hero h1 {
            font-family: 'Italiana', serif;
            font-size: 3.5rem;
            color: #d2b48c;
            margin-bottom: 10px;
        }
        .categories-hero p {
            color: #a0a0a0;
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }
        .categories-container {
            max-width: 1200px;
            margin: 60px auto 120px;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }
        .category-card {
            background: #151515;
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.4s ease;
            display: flex;
            flex-direction: column;
            text-decoration: none;
        }
        .category-card:hover {
            transform: translateY(-8px);
            border-color: #d2b48c;
            box-shadow: 0 12px 30px rgba(210, 180, 140, 0.15);
        }
        .category-img {
            height: 280px;
            background-color: #1c1c1c;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }
        .category-img::after {
            content: '';
            position: absolute;
            top:0; left:0; width:100%; height:100%;
            background: linear-gradient(to bottom, rgba(0,0,0,0.1), rgba(0,0,0,0.7));
        }
        .category-content {
            padding: 25px;
            text-align: center;
            position: relative;
            z-index: 2;
        }
        .category-content h3 {
            font-family: 'Italiana', serif;
            font-size: 2rem;
            color: #ffffff;
            margin: 0 0 10px;
            transition: color 0.3s ease;
        }
        .category-card:hover .category-content h3 {
            color: #d2b48c;
        }
        .category-content p {
            color: #888888;
            font-size: 0.95rem;
            margin: 0 0 20px;
            line-height: 1.5;
        }
        .explore-btn {
            display: inline-block;
            padding: 10px 24px;
            background: transparent;
            color: #d2b48c;
            border: 1px solid #d2b48c;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }
        .category-card:hover .explore-btn {
            background: #d2b48c;
            color: #0d0d0d;
        }
    </style>
</head>
<body>

    <?php include('header.php'); ?>

    <div class="categories-hero">
        <h1>Our Premium Collections</h1>
        <p>Explore our masterfully curated categories, designed for ultimate luxury, comfort, and state-of-the-art elegance.</p>
    </div>

    <div class="categories-container">
        <!-- Category 1 -->
        <a href="shop.php?category=1" class="category-card">
            <div class="category-img" style="background-image: url('assets/1.png');"></div>
            <div class="category-content">
                <h3>Men's Apparel</h3>
                <p>Sharply tailored suits, premium casual wear, and sophisticated outerwear crafted for the modern gentleman.</p>
                <div class="explore-btn">Explore Collection</div>
            </div>
        </a>

        <!-- Category 2 -->
        <a href="shop.php?category=2" class="category-card">
            <div class="category-img" style="background-image: url('assets/2.png');"></div>
            <div class="category-content">
                <h3>Women's Fashion</h3>
                <p>Stunning evening gowns, chic daily ensembles, and elegant drapery designed to capture attention effortlessly.</p>
                <div class="explore-btn">Explore Collection</div>
            </div>
        </a>

        <!-- Category 3 -->
        <a href="shop.php?category=3" class="category-card">
            <div class="category-img" style="background-image: url('assets/3.png');"></div>
            <div class="category-content">
                <h3>Luxury Accessories</h3>
                <p>Curated leather goods, statement timepieces, and artisan-crafted jewelry to finalize your signature look.</p>
                <div class="explore-btn">Explore Collection</div>
            </div>
        </a>

        <!-- Category 4 -->
        <a href="shop.php?category=4" class="category-card">
            <div class="category-img" style="background-image: url('assets/4.png');"></div>
            <div class="category-content">
                <h3>High-End Footwear</h3>
                <p>Masterfully cobble-stitched leather boots, velvet heels, and bespoke footwear offering uncompromising style.</p>
                <div class="explore-btn">Explore Collection</div>
            </div>
        </a>
    </div>

</body>
</html>
