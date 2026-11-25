<!DOCTYPE html>

<head>
</head>

<body>

    <?php 

        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "librarydb";
        
        // Create connection
        $conn = new mysqli($servername, $username, $password, $dbname);        
        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        } 

        // adding values to user table

        if ( isset($_POST['Username']) 
            && isset($_POST['Password']) 
            && isset($_POST['FirstName']) 
            && isset($_POST['Surname'])
            && isset($_POST['AddressLine1'])
            && isset($_POST['AddressLine2'])
            && isset($_POST['City'])
            && isset($_POST['Telephone'])
            && isset($_POST['Mobile'])
            ) {
            
            $a = $_POST['Username'];
            $b = $_POST['Password'];
            $c = $_POST['FirstName'];
            $d = $_POST['Surname'];
            $e = $_POST['AddressLine1'];
            $f = $_POST['AddressLine2'];
            $g = $_POST['City'];
            $h = $_POST['Telephone'];
            $i = $_POST['Mobile'];
            $sql = "INSERT INTO users (Username, Password, FirstName, Surname, AddressLine1, AddressLine2, City, Telephone, Mobile) VALUES ('$a', '$b', '$c', '$d', '$e', '$f','$g','$h','$i')";

            if ($conn->query($sql) === TRUE) {
                echo "New record created successfully";
            } 
            else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }

            $conn->close();
        }

    ?>

    <p>Add A New User</p>

    <form method="post">
        <p>Username:
        <input type="text" name="Username"></p>
        <p>Password:
        <input type="text" name="Password"></p>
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
        <p><input type="submit" value="Add New"/></p>
    </form>

</body>

</html> 
