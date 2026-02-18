<?php 
    session_start();
    include("connect.php");

    if(!isset($_SESSION['email'])) {
        header("Location: index.php");
        exit();
    }

    if(isset($_POST['post'])) {
        $content = mysqli_real_escape_string($conn, $_POST['content']);
        $email = $_SESSION['email'];

        if(!empty($content)) {
            $sql="INSERT INTO poems (user_email, content) VALUES('$email', '$content')";
            mysqli_query($conn, $sql);
        }
    }

    header("Location: homepage.php");
    exit();
?>