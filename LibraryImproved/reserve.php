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
<html lang="en">

<head>
    <?php include 'head.php'; ?>
    <title>Reserve this book? | Library</title>
</head>

<body>

<?php include 'header.php'; ?>

<main class="page">
    <div class="card card-wide">
        <h1>Reserve this book?</h1>
        <dl class="book-details">
            <div><dt>Title</dt><dd><?php echo(htmlentities($row["BookTitle"])); ?></dd></div>
            <div><dt>Author</dt><dd><?php echo(htmlentities($row["Author"])); ?></dd></div>
            <div><dt>ISBN</dt><dd><?php echo(htmlentities($row["ISBN"])); ?></dd></div>
            <div><dt>Edition</dt><dd><?php echo(htmlentities($row["Edition"])); ?></dd></div>
            <div><dt>Year</dt><dd><?php echo(htmlentities($row["Year"])); ?></dd></div>
            <div><dt>Category</dt><dd><?php echo(htmlentities($row["CategoryID"])); ?></dd></div>
        </dl>
        <form method="post">
            <input type="hidden" name="ISBN" value="<?php echo(htmlspecialchars($row["ISBN"])); ?>">
            <div class="actions">
                <input type="submit" name="confirm" value="Reserve" class="">
                <a class="btn btn-outline" href="search.php">Cancel</a>
            </div>
        </form>
    </div>
</main>

<?php include 'footer.php'; ?>
</body>

</html>