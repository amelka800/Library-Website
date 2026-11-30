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

<!DOCTYPE html>

<head>
</head>

<body>

    <?php include 'header.php'; ?>

    <h1>Please Log In</h1>

    <?php
        if ( isset($_SESSION["error"]) ) {
            echo('<p style="color:red">Error:'.
            $_SESSION["error"]."</p>\n");
            unset($_SESSION["error"]);
        }
    ?>

    <form method="post">
    <p>Username: <input type="text" name="Username" value=""></p>
    <p>Password: <input type="text" name="Password" value=""></p>
    <p><input type="submit" value="Log In"></p>
    <a href="registration.php">sign up</a>
    </form>

    <?php include 'footer.php'; ?>

</body>

</html> 