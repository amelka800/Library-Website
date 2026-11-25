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
</body>
</html>