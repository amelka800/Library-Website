<?php

    session_start();
    include 'db_connect.php';

    $message = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['Username'];
        $password = $_POST['Password'];

        // select equivelant password of username selected
        $sql = $conn->prepare("SELECT  Password, FirstName FROM users WHERE Username = ?");
        $sql->bind_param("s", $username);
        $sql->execute();
        $sql->store_result();

        if($sql->num_rows > 0){
            $sql->bind_result($db_password, $firstname);
            $sql->fetch();

            if ($password === $db_password){
                //$message = "Login Successful";
                session_regenerate_id(true);

                // redirect to home page
                
                $_SESSION['FirstName'] = $firstname;
                $sql->close();
                header("Location: main.php");
                exit();
            } 
        

        }

        $message = "Incorrect";
        $sql->close();
        
    }
?>

<!DOCTYPE html>
<html lanf="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in | Library</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="font-family: sans-serif;">
    <div class="page">
        <aside class="brand">
            <div>
                <h1>Your next read is waiting.</h1>
                <p>Log in to browse the library, rent books and manage what you have out.</p>
            </div>
            <div class="shelf" aria-hidden="true">
                <span></span><span></span><span></span><span></span>
                <span></span><span></span><span></span><span></span>
            </div>
        </aside>

        <main class="main">
            <div class="card">
                <h2>Log in</h2>
                <p class="sub">Welcome back. Enter your details to continue.</p>


    <?php if ($message !== ""): ?>
        <div class="alert alert-danger">
        <?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post">
                    <div class="field">
                        <label for="Username">Username</label>
                        <input type="text" id="Username" name="Username" autocomplete="username" required>
                    </div>
                    <div class="field">
                        <label for="Password">Password</label>
                        <input type="password" id="Password" name="Password" autocomplete="current-password" required>
                    </div>
                    <button type="submit" class="btn">Log in</button>
                </form>

                <p class="switch">New to the library? <a href="Registration.php">Create an account</a></p>
            </div>
        </main>

    </div>

    <footer>
        <div class="footer-content">
            <div class="footer-col">
            <h3>Library</h3>
            <ul>
                <li><a href="main.php">Home</a></li>
                <li><a href="Login.php">Log in</a></li>
                <li><a href="Registration.php">Create an account</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Contact</h3>
            <ul>
                <li><a href="tel:+353871234567">+353 87 123 4567</a></li>
                <li><a href="mailto:info@library.ie">info@library.ie</a></li>
                <li>23 Square Drive, Courts, Dublin, Ireland</li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Opening hours</h3>
            <ul>
                <li>Mon to Fri: 9:00 to 18:00</li>
                <li>Saturday: 10:00 to 16:00</li>
                <li>Sunday: Closed</li>
            </ul>
        </div>
        </div>
        
        <hr>
        <p class="footer-cr">@2026 All rights reserved</p>
    </footer>
    
</body>
</html>