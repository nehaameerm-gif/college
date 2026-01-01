<?php
session_start();
if(!isset($_SESSION['username'])){
    header('Location: index.php');
    exit;
}
?>
<?php
include('../connect.php');
if(isset($_GET['id'])){
    $id=$_GET['id'];
//     if($id==""){
//     header("Location: course_list.php");
//      exit;
// }
    $sql="DELETE FROM`courses` WHERE `id`='$id'";
    $result=mysqli_query($conn,$sql);
    if($result){
        echo"Data Deleated Successfully";
        header("Location:course_list.php"); 
    }else{
        die(mysqli_error($conn));
    }
}
?>