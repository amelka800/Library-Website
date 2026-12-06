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

    // ---- pagination ----
    $perPage    = 5;
    $totalRows  = $result->num_rows;
    $totalPages = max(1, (int)ceil($totalRows / $perPage));

    $page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
    $page = max(1, min($page, $totalPages));   // keep page in range
    $offset = ($page - 1) * $perPage;

    // keep the current search in the page links
    $searchQS = $_GET;
    unset($searchQS["page"], $searchQS["submit"]);



?> 


<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'head.php'; ?>
    <title>Search | Library</title>
</head>

<body>

<?php include 'header.php'; ?>

<main class="page">
    <h1>Search</h1>

    <?php include 'flash.php'; ?>

    <div class="search-grid">
        <form method="get" class="card">
            <div class="inline-fields">
                <div class="field">
                    <label for="BookTitle">Title</label>
                    <input type="text" id="BookTitle" name="BookTitle" value="<?php echo htmlspecialchars($title); ?>">
                </div>
                <div class="field">
                    <label for="Author">Author</label>
                    <input type="text" id="Author" name="Author" value="<?php echo htmlspecialchars($author); ?>">
                </div>
            </div>
            <input type="submit" name="submit" value="Search">
        </form>

        <form method="get" class="card">
            <div class="field">
                <label for="CategoryId">Category</label>
                <select id="CategoryId" name="CategoryId">
                    <option value="">Select a category</option>
                    <?php while ($cat = $catResult->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($cat['CateroryId']) ?>"
                            <?= ((string)$categoryId === (string)$cat['CateroryId']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['CategoryDescription']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <input type="submit" name="submit" value="Search">
        </form>
    </div>

    <?php if($searched): ?>
        <p><a href="search.php">&laquo; Show all books</a></p>
    <?php endif; ?>

    <?php if($result->num_rows > 0): ?>
        <h2>Books</h2>
        <div class="table-wrap">
        <table>
            <thead>
                <tr><th>ISBN</th><th>Title</th><th>Author</th><th>Edition</th><th>Year</th><th>Category</th><th>Reserve</th></tr>
            </thead>
            <tbody>
            <?php
                $result->data_seek($offset);   // jump to the first row of this page
                $shown = 0;
                while($shown < $perPage && $row = $result->fetch_assoc()) {
                    $shown++;
            ?>
                <tr>
                    <td><?php echo(htmlentities($row["ISBN"])); ?></td>
                    <td><?php echo(htmlentities($row["BookTitle"])); ?></td>
                    <td><?php echo(htmlentities($row["Author"])); ?></td>
                    <td><?php echo(htmlentities($row["Edition"])); ?></td>
                    <td><?php echo(htmlentities($row["Year"])); ?></td>
                    <td><?php echo(htmlentities($row["CategoryDescription"])); ?></td>
                    <td>
                        <?php if($row["Reserved"] === "N"): ?>
                            <a class="btn btn-small" href="reserve.php?ISBN=<?php echo urlencode($row["ISBN"]); ?>">Reserve</a>
                        <?php else: ?>
                            <span class="badge">Reserved</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
        </div>

        <?php if($totalPages > 1): ?>
            <nav class="pagination" aria-label="Pages">
                <?php
                    if($page > 1){
                        $qs = http_build_query($searchQS + ["page" => $page - 1]);
                        echo '<a href="search.php?'.htmlspecialchars($qs).'">&laquo; Previous</a>';
                    }
                    for($i = 1; $i <= $totalPages; $i++){
                        if($i === $page){
                            echo "<strong>$i</strong>";
                        }
                        else{
                            $qs = http_build_query($searchQS + ["page" => $i]);
                            echo '<a href="search.php?'.htmlspecialchars($qs).'">'.$i.'</a>';
                        }
                    }
                    if($page < $totalPages){
                        $qs = http_build_query($searchQS + ["page" => $page + 1]);
                        echo '<a href="search.php?'.htmlspecialchars($qs).'">Next &raquo;</a>';
                    }
                ?>
            </nav>
        <?php endif; ?>
    <?php else: ?>
        <div class="card empty">No books match your search. Try a different title, author or category.</div>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>
</body>

</html>