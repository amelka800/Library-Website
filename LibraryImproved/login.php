<?php

    session_start();
    include 'connect_db.php';

    unset($_SESSION["Username"]);

    if ( isset($_POST["Username"]) && isset($_POST["Password"]) ) { 

        $username = trim($_POST['Username']);
        $password = $_POST['Password'];

        if($username == '' || $password == ''){
            $_SESSION["error"] = "Missing information";
            header('Location: login.php');
            return;
        }

        $sql = $conn->prepare("SELECT Password, Username FROM users WHERE Username=?");
        $sql->bind_param("s", $username);
        $sql->execute();
        $sql->bind_result($db_password, $db_username);
        $sql->fetch();

        if ( $_POST['Password'] === $db_password ) { 
            $_SESSION["Username"] = $_POST["Username"];
            $_SESSION["success"] = "Logged in.";
            header( 'Location: search.php' ) ;
            return;
            } 
        else {
            $_SESSION["error"] = "Incorrect password or username.";
            header( 'Location: login.php' ) ;
            return; } 
    } 
    else if ( count($_POST) > 0 ) { 
        $_SESSION["error"] = "Missing Required Information";
        header( 'Location: login.php' ) ;
        return;
    }

?>

<?php require_once "books.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'head.php'; ?>
    <title>Log in | Library</title>
</head>

<body>

<?php include 'header.php'; ?>

<main>
    <section class="split">
        <div class="split-art">
            <div>
                <h1>Your next read is waiting.</h1>
                <p>Log in to browse the library, rent books and manage what you have out.</p>
            </div>
            <?= book_spines() ?>
        </div>
        <div class="split-form">
            <div class="card">
                <h1>Log in</h1>
                <p class="sub">Welcome back. Enter your details to continue.</p>

                <?php include 'flash.php'; ?>

                <form method="post">
                    <div class="field">
                        <label for="Username">Username</label>
                        <input type="text" id="Username" name="Username" value="">
                    </div>
                    <div class="field">
                        <label for="Password">Password</label>
                        <input type="password" id="Password" name="Password" value="">
                    </div>
                    <input type="submit" value="Log in" class="btn-block">
                    <p class="form-footer">New to the library? <a href="registration.php">Create an account</a></p>
                </form>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>
</body>

</html>