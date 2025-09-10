<?php
    include "config.php";
    if(isset($_FILES['fileToUpload'])){
        $errors = array();
        $file_name = $_FILES['fileToUpload']['name'];
        $file_size = $_FILES['fileToUpload']['size'];
        $file_temp = $_FILES['fileToUpload']['tmp_name'];
        $file_type = $_FILES['fileToUpload']['type'];
        $file_ext  = strtolower(end(explode('.',$file_name)));
        $extension = array("jpeg","jpg","png");

        if(in_array($file_ext,$extension) === false){
            $errors[] = "please upload valid extension image";
        }
        if($file_size > 2097152){
            $errors = "Please upload 2mb image";
        }
        if(empty($errors) == true){
            move_uploaded_file($file_temp ,"upload/".$file_name);
        }else{
            print_r($errors);
            die();
        }

    }
    session_start();
    $title = mysqli_real_escape_string($conn, $_POST['post_title']);
    $descriptions = mysqli_real_escape_string($conn, $_POST['postdesc']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $date = date("d M,Y");
    $author = $_SESSION['user_id'];
    $sql = "INSERT INTO post(title, descriptionz, category, post_date, author, post_img) 
    VALUES('{$title}','{$descriptions}','{$category}','{$date}','{$author}', '{$file_name}');";
    $sql .="UPDATE category SET post = post + 1 WHERE category_id = {$category}";
    if(mysqli_multi_query($conn, $sql)){
        header("location: {$hostname}/admin/post.php");
    }else{
       echo '<class class="alert alert-danger">Oops! Some Thing Went Wrong</class>';
    }
?>