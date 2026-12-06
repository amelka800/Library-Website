<?php
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    $loggedIn = isset($_SESSION["Username"]);
    $current  = basename($_SERVER['PHP_SELF']);

    if ($loggedIn) {
        $links = ['index.php' => 'Home', 'search.php' => 'Search', 'viewReserved.php' => 'Reserved', 'logout.php' => 'Log out'];
    } else {
        $links = ['index.php' => 'Home', 'login.php' => 'Log in', 'registration.php' => 'Sign up'];
    }
?>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="index.php">Library Reservation System</a>
        <nav aria-label="Main">
            <?php foreach ($links as $file => $label): ?>
                <a href="<?= $file ?>"<?= $current === $file ? ' class="active"' : '' ?>><?= $label ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>