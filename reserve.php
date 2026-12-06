<?php

    session_start();

        // must be logged in to reserve a book
    if(!isset($_SESSION["Username"])){
        $_SESSION["error"] = "Please log in to reserve a book.";
        header( 'Location: login.php' ) ;
        return;
    }

    include 'connect_db.php';

    $isbn = "";

    if(isset($_POST["ISBN"])){
        $isbn = $_POST["ISBN"];
    }
    else if(isset($_GET["ISBN"])){
        $isbn = $_GET["ISBN"];
    }   

    $sql = $conn->prepare("SELECT ISBN, BookTitle, Author, Edition, `Year`, CategoryID, Reserved FROM books WHERE ISBN = ?");
    $sql->bind_param("s", $isbn);
    $sql->execute();
    $result = $sql->get_result();
    $row = $result->fetch_assoc();
    $sql->close();

    if(!$row){
        $_SESSION["error"] = "That book could not be found.";
        header( 'Location: search.php' ) ;
        return;
    }

    if($row["Reserved"] !== "N"){
        $_SESSION["error"] = "Sorry, that book is already reserved.";
        header( 'Location: search.php' ) ;
        return;
    }
    
    if(isset($_POST["confirm"])){

        $username = $_SESSION["Username"];

        $update = $conn->prepare("UPDATE books SET Reserved='Y' WHERE ISBN=? AND Reserved = 'N'");
        $update->bind_param("s", $isbn);
        $update->execute();
        $update->close();

        
        $sql = $conn->prepare("INSERT INTO reservations (ISBN, UserName, ReservedDate) VALUES (?,?,CURDATE())");
        $sql->bind_param("ss", $isbn, $username); 
        $sql->execute();
        $sql->close();

        $_SESSION["success"] = "You have reserved \"" . $row["BookTitle"] . "\".";
        header( 'Location: search.php' ) ;
        return;
    }
        
    
?>

<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserve | Library</title>
</head>

<body>

    <?php include 'header.php'; ?>

<?php


//show contents of books

    
        
    
        echo "<h2>do you want to reserve this book</h2>";
        echo "<table border='1'>";
        echo "<tr><th>ISBN</th><th>BOOK TITLE</th><th>AUTHOR</th><th>EDITION</th><th>YEAR</th><th>CATEGORY</th></tr>";
        
        
            echo "<tr><td>";
            echo(htmlentities($row["ISBN"]));
            echo("</td><td>");
            echo(htmlentities($row["BookTitle"]));
            echo("</td><td>");
            echo(htmlentities($row["Author"]));
            echo("</td><td>\n");
            echo(htmlentities($row["Edition"]));
            echo("</td><td>\n");
            echo(htmlentities($row["Year"]));
            echo("</td><td>\n");
            echo(htmlentities($row["CategoryID"]));
            echo("</td></tr>\n");
        echo "</table>";
    

    ?>

    <form method="post">
    <input type="hidden" name="ISBN" value="<?php echo(htmlspecialchars($row["ISBN"])); ?>">
    <p><input type="submit" name="confirm" value="Reserve"></p>
    </form>

    <a href="search.php">cancel</a>
    
    <?php include 'footer.php'; ?>

</body>

</html>