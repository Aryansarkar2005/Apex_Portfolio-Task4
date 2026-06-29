<!-- header.php -->
<nav class="navbar">
    <div class="nav-spacer"></div>
    <div class="logo-container">
        <a href="index.php" class="logo serif-text">STAR Collections</a>
    </div>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="categories.php">Categories</a>
        <a href="cart.php">Cart (0)</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </div>
</nav>
