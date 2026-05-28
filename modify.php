<?
    session_start();
?>

<meta charset="utf-8">

<?php
    $userid=$_POST['id'];
    $pass = $_POST['pass'];
    $name = $_POST['name'];
    $hp = $_POST['hp'];
    $email = $_POST['email'];

    include "dbconn.php";
    mysqli_query($connect, 'set names utf8');

    $sql = "update mb1 set pass='$pass', name='$name', hp='$hp', email='$email' where id='$_SESSION[userid]'";

    $result = mysqli_query($connect, $sql);
    mysqli_close($connect);

    echo "
        <script>
            location.href = 'main.html';
        </script>
        ";
?>