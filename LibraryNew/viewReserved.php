<?php

    session_start();

    // must be logged in to reserve a book
    if(!isset($_SESSION["Username"])){
        $_SESSION["error"] = "Please log in to view your reserved books.";
        header( 'Location: login.php' ) ;
        return;
    }

    include 'connect_db.php';

    $username = $_SESSION["Username"];

    $sql = $conn->prepare("SELECT BookTitle, ISBN, Username, ReservedDate FROM reservations JOIN books using(ISBN) WHERE Username = ?");
    $sql->bind_param("s", $username);
    $sql->execute();
    $result = $sql->get_result();
    $sql->close();


?>

<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View reservations | Library</title>
</head>

<body>

    <?php include 'header.php'; ?>

<?php


//show contents of books


        echo "<h2>Your reserved books</h2>";

        if($result->num_rows >0){
            echo "<table border='1'>";
            echo "<tr><th>TITLE</th><th>DATE RESERVED</th></tr>";
            
            while($row = $result->fetch_assoc()){
                echo "<tr><td>";
                echo(htmlentities($row["BookTitle"]));
                echo("</td><td>");
                echo(htmlentities($row["ReservedDate"]));
                echo("</td><td>");
                echo('<a href="return.php?ISBN='.urlencode($row["ISBN"]).'">Return</a>');
                echo("</td></tr>\n");
            }

            echo "</table>";
        }
        else{
            echo "<p>You have no reserved books.</p>";
        }

    ?>

    <a href="search.php">cancel</a>
    
    <?php include 'footer.php'; ?>

</body>

</html>