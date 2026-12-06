<?php

    session_start();

    // must be logged in to reserve a book
    if(!isset($_SESSION["Username"])){
        $_SESSION["error"] = "Please log in to reserve a book.";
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
<html lang="en">

<head>
    <?php include 'head.php'; ?>
    <title>Reserved | Library</title>
</head>

<body>

<?php include 'header.php'; ?>

<main class="page">
    <h1>Your reserved books</h1>

    <?php include 'flash.php'; ?>

    <?php if($result->num_rows > 0): ?>
        <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Title</th><th>Date reserved</th><th>Return</th></tr>
            </thead>
            <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo(htmlentities($row["BookTitle"])); ?></td>
                    <td><?php echo(htmlentities($row["ReservedDate"])); ?></td>
                    <td><a class="btn btn-brown btn-small" href="return.php?ISBN=<?php echo urlencode($row["ISBN"]); ?>">Return</a></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        </div>
    <?php else: ?>
        <div class="card empty">
            <p>You have no reserved books yet.</p>
            <a class="btn" href="search.php">Find a book</a>
        </div>
    <?php endif; ?>

    <div class="actions">
        <a class="btn btn-outline" href="search.php">Back to search</a>
    </div>
</main>

<?php include 'footer.php'; ?>
</body>

</html>