<nav class="site-nav">
    <div class="logo"><a href="home.php">happy library</a></div>
    <div class="navigation-buttons">
        <a href="home.php">Home</a>
        <a href="home.php#books">Books</a>
        <a href="<?= is_staff() ? 'adminHistory.php' : 'history.php' ?>">History</a>
        <?php if (is_staff()): ?>
            <a href="add_book.php">Add Book</a>
            <a href="register.php">Register Member</a>
        <?php endif; ?>
        <form action="logout.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <button class="danger" type="submit">Logout</button>
        </form>
    </div>
</nav>
