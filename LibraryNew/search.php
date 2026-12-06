<?php

    session_start();

    if (!isset($_SESSION["Username"])) {
        header('Location: login.php');
        return;
    }
    include 'connect_db.php';


    $searched = false;
    $result = null;
    $title = "";
    $author = "";
    $categoryId = "";

    $sql = $conn->prepare("SELECT b.ISBN, b.BookTitle, b.Author, b.Edition, b.`Year`, c.CategoryDescription, b.Reserved FROM books b JOIN categories c ON b.CategoryId = c.CateroryID");
    $sql->execute();
    $result = $sql->get_result();

    $catResult = $conn->query("SELECT CateroryId, CategoryDescription FROM categories ORDER BY CategoryDescription");
    

    // if book or author inputted
    if(isset($_GET["BookTitle"]) || isset($_GET["Author"])){
        // if entered save value, else save as ""
        $title = isset($_GET["BookTitle"])? $_GET["BookTitle"] :"";
        $author = isset($_GET["Author"])? $_GET["Author"] :"";


        // if nothing is emrered into search
        if($title === "" && $author === ""){
            $_SESSION["error"] = "Please enter a book title and/or an author.";
            header( 'Location: search.php' ) ;
            return; // leave loop if nothing entered
        }

        $searched = true;

        // if both are entered 
        if ($title !== "" && $author !== ""){
            $sql = $conn->prepare("SELECT b.ISBN, b.BookTitle, b.Author, b.Edition, b.`Year`, c.CategoryDescription, b.Reserved FROM books b JOIN categories c ON b.CategoryId = c.CateroryID WHERE BookTitle LIKE ? AND Author LIKE ?");
            $titleLike  = "%" . $title . "%";
            $authorLike  = "%" . $author . "%";
            $sql->bind_param("ss", $titleLike, $authorLike);
        }

        // if title is entered
        else if ($title !== ""){
            $sql = $conn->prepare("SELECT b.ISBN, b.BookTitle, b.Author, b.Edition, b.`Year`, c.CategoryDescription, b.Reserved FROM books b JOIN categories c ON b.CategoryId = c.CateroryID WHERE BookTitle LIKE ?");
            $titleLike  = "%" . $title . "%";
            $sql->bind_param("s", $titleLike);
        }

        // if title is entered
        else if($author !== ""){
            $sql = $conn->prepare("SELECT b.ISBN, b.BookTitle, b.Author, b.Edition, b.`Year`, c.CategoryDescription, b.Reserved FROM books b JOIN categories c ON b.CategoryId = c.CateroryID WHERE Author LIKE ?");
            $authorLike  = "%" . $author . "%";
            $sql->bind_param("s", $authorLike);
        }

        $sql->execute();
        $result = $sql->get_result();

    }

    
    // if category searched 
    if(isset($_GET["CategoryId"])){
        // if entered save value, else save as ""
        $categoryId = $_GET["CategoryId"];


        // if nothing is emrered into search
        if($categoryId === ""){
            $_SESSION["error"] = "Please enter a category.";
            header( 'Location: search.php' ) ;
            return; // leave loop if nothing entered
        }

        $searched = true;

        // 
        if ($categoryId !== ""){
            $sql = $conn->prepare("SELECT b.ISBN, b.BookTitle, b.Author, b.Edition, b.`Year`, c.CategoryDescription, b.Reserved FROM books b JOIN categories c ON b.CategoryId = c.CateroryID WHERE CategoryId=?");
            $sql->bind_param("s", $categoryId);
        }

        $sql->execute();
        $result = $sql->get_result();
    }

    // pagination 
    $perPage = 5; // amount of pages to be displayed per page 
    $totalRows = $result->num_rows; // amount of results fetched 
    $totalPages = max(1, (int)ceil($totalRows / $perPage)); // how many pages will be needed 

    $page = isset($_GET["page"]) ? (int)$_GET["page"] : 1; // 
    $page = max(1, min($page, $totalPages));   // keep page in range
    $offset = ($page - 1) * $perPage;

    // keep the current search in the page links
    $searchQS = $_GET;
    unset($searchQS["page"], $searchQS["submit"]);



?> 


<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search | Library</title>
</head>

<body>

    <?php include 'header.php'; ?>

    <h1>search</h1>

    <?php
        if ( isset($_SESSION["error"]) ) {
            echo('<p style="color:red">Error:'.
            $_SESSION["error"]."</p>\n");
            unset($_SESSION["error"]);
        }
    ?>
    
    <form method="get">
    <p>Title: <input type="text" name="BookTitle" value="<?php echo htmlspecialchars($title); ?>"></p>
    <p>Author: <input type="text" name="Author" value="<?php echo htmlspecialchars($author); ?>"></p>
    <p><input type="submit" name="submit" value="Search"></p>
    </form>

    <form method="get">
    <p><label for="">Category:
    <select name="CategoryId">
    <option value="">-- Please Select --</option>
    <?php while ($cat = $catResult->fetch_assoc()): ?>
        <option value = "<?= htmlspecialchars($cat['CateroryId']) ?>"
            <?= ((string)$categoryId === (string)$cat['CateroryId']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($cat['CategoryDescription']) ?>
        </option>
    <?php endwhile; ?>
    </select></p>
    <p><input type="submit" name="submit" value="Search"></p>
    </form>

    <?php

    //show contents of books



    if($result->num_rows > 0){
        
        echo "<h2>BOOKS TABLE</h2>";
        echo "<table border='1'>";
        echo "<tr><th>ISBN</th><th>BOOK TITLE</th><th>AUTHOR</th><th>EDITION</th><th>YEAR</th><th>CATEGORY</th></th><th>RESERVE</th></tr>";
        
        $result->data_seek($offset);   // jump to the first row of this page
        $shown = 0;

        while($shown < $perPage && $row = $result->fetch_assoc()) {
            $shown++;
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
            echo(htmlentities($row["CategoryDescription"]));
            echo("</td><td>\n");
            if($row["Reserved"] === "N"){
                echo('<a href="reserve.php?ISBN='.urlencode($row["ISBN"]).'">Reserve</a>');
            }
            else{
                echo("Reserved");
            }
            echo("</td></tr>\n");
        } 
        echo "</table>";

        // page links
        if($totalPages > 1){
            echo "<p>";
            if($page > 1){
                $qs = http_build_query($searchQS + ["page" => $page - 1]);
                echo '<a href="search.php?'.htmlspecialchars($qs).'">&laquo; Previous</a> ';
            }
            for($i = 1; $i <= $totalPages; $i++){
                if($i === $page){
                    echo "<strong>$i</strong> ";
                }
                else{
                    $qs = http_build_query($searchQS + ["page" => $i]);
                    echo '<a href="search.php?'.htmlspecialchars($qs).'">'.$i.'</a> ';
                }
            }
            if($page < $totalPages){
                $qs = http_build_query($searchQS + ["page" => $page + 1]);
                echo '<a href="search.php?'.htmlspecialchars($qs).'">Next &raquo;</a>';
            }
            echo "</p>";
        }
    }

    else {
        echo "0 results";
    }

    ?>
    
    <?php include 'footer.php'; ?>
</body>

</html>