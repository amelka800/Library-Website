<?php session_start(); $loggedIn = isset($_SESSION["Username"]); require_once "books.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'head.php'; ?>
    <title>Home | Library</title>
</head>

<body>

<?php include 'header.php'; ?>

<main>
    <section class="split">
        <div class="split-art">
            <div>
                <h1>Your next read is waiting.</h1>
                <p>Find a book, reserve it in a couple of clicks and keep track of what you have out.</p>
            </div>
            <?= book_spines() ?>
        </div>
        <div class="split-form">
            <div class="card">
                <?php if ($loggedIn): ?>
                    <h1>Welcome back</h1>
                    <p class="sub">Ready to find something to read?</p>
                    <div class="actions">
                        <a class="btn" href="search.php">Search books</a>
                        <a class="btn btn-outline" href="viewReserved.php">My reserved books</a>
                    </div>
                <?php else: ?>
                    <h1>Welcome</h1>
                    <p class="sub">Log in or create an account to browse and reserve books.</p>
                    <div class="actions">
                        <a class="btn" href="login.php">Log in</a>
                        <a class="btn btn-outline" href="registration.php">Sign up</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>
</body>

</html>