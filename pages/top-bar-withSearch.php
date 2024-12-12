<!-- top-bar.php -->
<div class="top-bar">
    <div class="logo">
        <img src="../assets/images/logo.png" alt="Logo">
        <span>Company Name</span>
    </div>
    <div class="search-bar">
        <form action="search.php" method="GET">
            <input type="text" name="query" placeholder="Search by name" required>
            <button type="submit" title="Search">
                <span class="material-symbols-outlined">search</span>
            </button>
        </form>
    </div>
    <div class="icons">
        <div title="Like" class="Like">
            <a href="like.php" style="text-decoration: none; color: inherit;">
            <span class="material-symbols-outlined">favorite</span>
            </a>
            <span>0</span>
        </div>
        <div title="Cart" class="Cart">
            <a href="cart.php" style="text-decoration: none; color: inherit;">
                <span class="material-symbols-outlined">shopping_cart</span>
            </a>
            <span>0</span>
        </div>
        <div title="User" class="User">
            <a href="user.php" style="text-decoration: none; color: inherit;">
                <span class="material-symbols-outlined">account_circle</span>
            </a>
        </div>
        <div title="Logout" class="logout">
            <a href="../php_functions/logout.php" style="text-decoration: none; color: inherit;">
                <span class="material-symbols-outlined">logout</span>
            </a>
        </div>
    </div>
</div>
