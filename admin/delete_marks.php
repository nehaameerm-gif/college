<?php
$markid=$_GET['id'];
if($markid==""){
    header("Location: list_marks.php");
     exit;
}

include('../connect.php');
if(isset($_GET["id"])){
    $id=$_GET["id"];
    $sql = "DELETE FROM `marklist` WHERE `id`='$markid'";
    $result = mysqli_query($conn,$sql);
    if($result){
        echo "Data deleted successfully";
        header("Location: list_marks.php");
    }else{
        die(mysqli_error($conn));
    }
}
?>