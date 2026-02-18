<?php
    session_start();
    include("connect.php");

    if(!isset($_SESSION['email'])) {
        header("Location: index.php");
        exit();
    }

    $email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePage</title>
</head>
<body>
    <h2>Welcome</h2>
    <a href="logout.php">Logout</a>
    <?php 
        $query = mysqli_query($conn, "SELECT firstName, lastName FROM users where email='$email'");
        $user = mysqli_fetch_assoc($query);
        echo "<p>".$user['firstName']. "".$user['lastName']."</p>";
    ?>

    <hr>

    <form action="post.php" method="POST">
        <textarea name="content" rows="4" cols="50" placeholder="What's on your mind" required></textarea>
        <button type="submit" name="post">POST</button>
    </form>

    <hr>

    <h2>POSTS</h2>
        <?php
        $posts = mysqli_query($conn, "SELECT * FROM poems ORDER BY id DESC");

        while($row = mysqli_fetch_assoc($posts)) {
            echo "<div style='border:1px solid #ccc; padding:10px; margin-bottom:10px;'>";
            echo "<strong>".$row['user_email']."</strong><br>";
            echo "<p>".$row['content']."</p>";
            echo "</div>";
        }
        ?>

</body>
</html>
