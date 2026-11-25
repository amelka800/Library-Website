<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration | library</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

        <?php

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
                    array_push($error, "All fields are required");
                }
                
                // check passsword is 6 characters long
                if(strlen($password) != 6){
                    array_push($error, "password must be 6 chars long");
                }
                // check the password confirmation matches 
                if($password != $password_repeat){
                    array_push($error, "Password does not match");
                }
                // check mobile is 10
                if(strlen($mobile) != 10){
                    array_push($error, "Mobile number must be 10 characters long");
                }

                // unique username 
                $check = $conn->prepare("SELECT 1 FROM users WHERE Username = ?");
                $check->bind_param("s", $username);
                $check->execute();
                $check->store_result();

                if ($check->num_rows > 0) {
                    $error[] = "That username is already taken. Please choose another.";
                }
                $check->close();

                
                // count amount of errors to see if any are present
                if(count($error)==0){
                    
                    require_once "db_connect.php";

                    $sql = "INSERT INTO users (Username, Password, FirstName, Surname, AddressLine1, AddressLine2, City, Telephone, Mobile) VALUES  (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    
                    $stmt = mysqli_stmt_init($conn);

                    $prepareStmt = mysqli_stmt_prepare($stmt,$sql);

                    if($prepareStmt){
                        mysqli_stmt_bind_param($stmt,"sssssssss",$username, $password, $firstname, $surname, $add1, $add2, $city, $tel, $mobile);
                        
                        if (mysqli_stmt_execute($stmt)) {
                            $success = true;
                        } 
                        else {
                            echo "Error: " . mysqli_stmt_error($stmt);
                        }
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

<!---
        <form action="Registration.php" method="post">
            <p>Username:
            <input type="text" name="Username"></p>
            <p>Password:
            <input type="password" name="Password"></p>
            <p>Repeat Password:
            <input type="password" name="repeat_password"></p>
            <p>FirstName:
            <input type="text" name="FirstName"></p>
            <p>Surname:
            <input type="text" name="Surname"></p>
            <p>Address:
            <input type="text" name="AddressLine1"></p>
            <p>Address:
            <input type="text" name="AddressLine2"></p>
            <p>City:
            <input type="text" name="City"></p>
            <p>Telephone:
            <input type="text" name="Telephone"></p>
            <p>Mobile:
            <input type="text" name="Mobile"></p>
            <p><input type="submit" name="submit" value="Submit"/></p>
        </form>
--->

<div class="page">

        <aside class="brand">
            <div>
                <h1>Join the library.</h1>
                <p>Create an account to rent books, keep track of your loans and find your next favourite.</p>
            </div>
            <div class="shelf" aria-hidden="true">
                <span></span><span></span><span></span><span></span>
                <span></span><span></span><span></span><span></span>
            </div>
        </aside>

        <main class="main">
            <div class="card wide">
                <h2>Create your account</h2>
                <p class="sub">It only takes a minute. All fields are required.</p>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        Account created. <a href="Login.php">Log in now</a>
                    </div>
                <?php endif; ?>

                <?php if (count($error) > 0): ?>
                    <div class="alert alert-danger">
                        <ul>
                            <?php foreach ($error as $err): ?>
                                <li><?= htmlspecialchars($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="Registration.php" method="post">
                    <div class="grid">
                        <div class="field">
                            <label for="Username">Username</label>
                            <input type="text" id="Username" name="Username" value="<?= old('Username') ?>" autocomplete="username">
                        </div>
                        <div class="field">
                            <label for="Mobile">Mobile</label>
                            <input type="text" id="Mobile" name="Mobile" value="<?= old('Mobile') ?>" autocomplete="tel">
                        </div>

                        <div class="field">
                            <label for="Password">Password (6 characters)</label>
                            <input type="password" id="Password" name="Password" autocomplete="new-password">
                        </div>
                        <div class="field">
                            <label for="repeat_password">Repeat password</label>
                            <input type="password" id="repeat_password" name="repeat_password" autocomplete="new-password">
                        </div>

                        <div class="field">
                            <label for="FirstName">First name</label>
                            <input type="text" id="FirstName" name="FirstName" value="<?= old('FirstName') ?>" autocomplete="given-name">
                        </div>
                        <div class="field">
                            <label for="Surname">Surname</label>
                            <input type="text" id="Surname" name="Surname" value="<?= old('Surname') ?>" autocomplete="family-name">
                        </div>

                        <div class="field">
                            <label for="AddressLine1">Address line 1</label>
                            <input type="text" id="AddressLine1" name="AddressLine1" value="<?= old('AddressLine1') ?>">
                        </div>
                        <div class="field">
                            <label for="AddressLine2">Address line 2</label>
                            <input type="text" id="AddressLine2" name="AddressLine2" value="<?= old('AddressLine2') ?>">
                        </div>

                        <div class="field">
                            <label for="City">City</label>
                            <input type="text" id="City" name="City" value="<?= old('City') ?>">
                        </div>
                        <div class="field">
                            <label for="Telephone">Telephone</label>
                            <input type="text" id="Telephone" name="Telephone" value="<?= old('Telephone') ?>">
                        </div>
                    </div>

                    <button type="submit" name="submit" class="btn">Create account</button>
                </form>

                <p class="switch">Already have an account? <a href="Login.php">Log in</a></p>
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