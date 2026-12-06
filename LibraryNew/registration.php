<?php

    session_start();
    require_once "connect_db.php";

    $success = false;
    $error = array();
    
    if(isset($_POST["submit"])){

        $username = $_POST['Username'];
        $password = $_POST['Password'];
        $password_repeat = $_POST["repeat_password"];
        $firstname = $_POST['FirstName'];
        $surname = $_POST['Surname'];
        $add1 = $_POST['AddressLine1'];
        $add2 = $_POST['AddressLine2'];
        $city = $_POST['City'];
        $tel = $_POST['Telephone'];
        $mobile = $_POST['Mobile'];

        // check all fields have been filled out
        if(empty($username) OR empty($password)OR empty($firstname) OR empty($surname) OR empty($add1) OR empty($add2) OR empty($city) OR empty($tel) OR empty($mobile)){
            $error[]=("All fields are required");
        }
                
        // check passsword is 6 characters long
        if(strlen($password) != 6){
            $error[]=("password must be 6 chars long");
        }

        // check the password confirmation matches 
        if($password != $password_repeat){
            $error[]=("Password does not match");
        }

        // check mobile is 10
        if(strlen($mobile) != 10){
            $error[]=("Mobile number must be 10 characters long");
        }

        // check if username is already taken 
        if(!empty($username)){
            $check_username = $conn->prepare("SELECT Username FROM users WHERE Username=?");
            $check_username->bind_param("s", $username);
            $check_username->execute();
            $check_username->store_result();

            if($check_username->num_rows > 0){
                $error[] = "Username not available";
            }

            $check_username->close();
        }

        // count amount of errors to see if any are present
        // if successful value input
        if(count($error)==0){
                    
        require_once "connect_db.php"; // connect to database

        $sql = $conn->prepare("INSERT INTO users (Username, Password, FirstName, Surname, AddressLine1, AddressLine2, City, Telephone, Mobile) VALUES  (?, ?, ?, ?, ?, ?, ?, ?, ?)");         

        if($sql){
            $sql->bind_param("sssssssss",$username, $password, $firstname, $surname, $add1, $add2, $city, $tel, $mobile);
                        
            if ($sql->execute()) {
                $success = true;
            } 
            else {
                while($sql->error->fetch_assoc()){
                echo "Error: " . $sql->error;}
            }
            $sql->close();
        }
        else {
            die("Something went wrong");
        }
        }
    }

    // keeps typed values in the form after an error
    function old($key) {
        return isset($_POST[$key]) ? htmlspecialchars($_POST[$key]) : "";
    }

?>


<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up | Library</title>
</head>

<body>

    <?php include 'header.php'; ?>

    <h1>Sign Up</h1>

    <?php
        if($success){
            echo('<p style="color:green">Account created. <a href="login.php">Log in here</a></p>'."\n");
        }

        foreach($error as $e){
            echo('<p style="color:red">Error: '.htmlspecialchars($e)."</p>\n");
        }
    ?>

    <?php if(!$success){ ?>
    <form method="post">
    <p>Username: <input type="text" name="Username" value="<?php echo old('Username'); ?>"></p>
    <p>Password (6 characters): <input type="password" name="Password" value=""></p>
    <p>Repeat Password: <input type="password" name="repeat_password" value=""></p>
    <p>First Name: <input type="text" name="FirstName" value="<?php echo old('FirstName'); ?>"></p>
    <p>Surname: <input type="text" name="Surname" value="<?php echo old('Surname'); ?>"></p>
    <p>Address Line 1: <input type="text" name="AddressLine1" value="<?php echo old('AddressLine1'); ?>"></p>
    <p>Address Line 2: <input type="text" name="AddressLine2" value="<?php echo old('AddressLine2'); ?>"></p>
    <p>City: <input type="text" name="City" value="<?php echo old('City'); ?>"></p>
    <p>Telephone: <input type="numeric" name="Telephone" value="<?php echo old('Telephone'); ?>"></p>
    <p>Mobile (10 digits): <input type="number" name="Mobile" value="<?php echo old('Mobile'); ?>"></p>
    <p><input type="submit" name="submit" value="Sign Up"></p>
    <a href="login.php">already have an account? log in</a>
    </form>
    <?php } ?>


    <?php include 'footer.php'; ?>

</body>

</html>