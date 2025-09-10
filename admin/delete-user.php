<?php
    include "config.php";
    if(isset($_SESSION["username"])){
        header("Location: {$hostname}/admin/post.php");
    }
    $user_id  = $_GET['id'];
    $sql = "DELETE FROM user WHERE user_id ='{$user_id}'";
    if(mysqli_query($conn,$sql)){
        header ("location:{$hostname}/admin/users.php");
    }else
    {
        echo "some Thing Went Wrong.";
    }
    mysqli_close($conn);
?>