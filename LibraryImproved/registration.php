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
        if(count($error) == 0){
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
                echo "Error: " . $sql->error;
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


<?php require_once "books.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'head.php'; ?>
    <title>Sign up | Library</title>
</head>

<body>

<?php include 'header.php'; ?>

<main>
    <section class="split">
        <div class="split-art">
            <div>
                <h1>Join the library.</h1>
                <p>Create an account and start reserving books today.</p>
            </div>
            <?= book_spines() ?>
        </div>
        <div class="split-form top">
            <div class="card">
                <h1>Create your account</h1>
                <p class="sub">It only takes a minute.</p>

                <?php
                    if($success){
                        echo('<div class="alert alert-success">Account created! <a href="login.php">Log in here</a></div>'."\n");
                    }
                    foreach($error as $e){
                        echo('<div class="alert alert-error">'.htmlspecialchars($e)."</div>\n");
                    }
                ?>

                <?php if(!$success){ ?>
                <form method="post">
                    <div class="form-grid">
                        <div class="field full">
                            <label for="Username">Username</label>
                            <input type="text" id="Username" name="Username" value="<?php echo old('Username'); ?>">
                        </div>
                        <div class="field">
                            <label for="Password">Password <span class="hint">(6 characters)</span></label>
                            <input type="password" id="Password" name="Password" value="">
                        </div>
                        <div class="field">
                            <label for="repeat_password">Repeat password</label>
                            <input type="password" id="repeat_password" name="repeat_password" value="">
                        </div>
                        <div class="field">
                            <label for="FirstName">First name</label>
                            <input type="text" id="FirstName" name="FirstName" value="<?php echo old('FirstName'); ?>">
                        </div>
                        <div class="field">
                            <label for="Surname">Surname</label>
                            <input type="text" id="Surname" name="Surname" value="<?php echo old('Surname'); ?>">
                        </div>
                        <div class="field full">
                            <label for="AddressLine1">Address line 1</label>
                            <input type="text" id="AddressLine1" name="AddressLine1" value="<?php echo old('AddressLine1'); ?>">
                        </div>
                        <div class="field full">
                            <label for="AddressLine2">Address line 2</label>
                            <input type="text" id="AddressLine2" name="AddressLine2" value="<?php echo old('AddressLine2'); ?>">
                        </div>
                        <div class="field full">
                            <label for="City">City</label>
                            <input type="text" id="City" name="City" value="<?php echo old('City'); ?>">
                        </div>
                        <div class="field">
                            <label for="Telephone">Telephone</label>
                            <input type="numeric" id="Telephone" name="Telephone" value="<?php echo old('Telephone'); ?>">
                        </div>
                        <div class="field">
                            <label for="Mobile">Mobile <span class="hint">(10 digits)</span></label>
                            <input type="numeric" id="Mobile" name="Mobile" value="<?php echo old('Mobile'); ?>">
                        </div>
                    </div>
                    <input type="submit" name="submit" value="Sign up" class="btn-block">
                    <p class="form-footer">Already have an account? <a href="login.php">Log in</a></p>
                </form>
                <?php } ?>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>
</body>

</html>