<?php
session_start();
if(!isset($_SESSION['username'])){
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<?php include("../connect.php");
include 'adminheader.php';
 $courseid=$_GET['id'];
 if($courseid==""){
    header("Location: course_list.php");
     exit;
}
if (isset($_REQUEST['Submit'])) {
    $coursename = $_POST['courses_name'];
    $duration = $_POST['duration'];
    $fees = $_POST['fees'];
    $description = $_POST['description'];
    $sql = "UPDATE `courses` SET `course_name`= '$coursename', `duration`= '$duration', `fees`='$fees', `description`='$description' WHERE `id`='$courseid'";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo "Data inserted successfully";
    } else {
        die(mysqli_error($conn));
    }
}

?>
<html lang="eng">
<link rel="stylesheet" href="../assets/css/style.css">
<div class="form">
    <h2>ADD COURSE</h2>
    <?php
   
    $coursesql="SELECT * FROM `courses` WHERE `id`='$courseid'";
    $courseresult=mysqli_query($conn,$coursesql);
    $courserow=mysqli_fetch_assoc($courseresult);
    ?>
    <form action="" method="post">
        <div class="subform">
        <label for="coursename">Coursename:</label><br>
        <input type="text" id="courses_name" required name="courses_name" value="<?php echo $courserow['course_name']; ?>"><br>
        <label for="duration">Duration:</label><br>
        <input type="text" id="duration" required name="duration" value="<?php echo $courserow['duration']; ?>"><br><br>
        <label for="fees">fees:</label><br>
        <input type="text" id="fees"required name="fees" value="<?php echo $courserow['fees']; ?>"><br><br>
        <label for="description">description:</label><br>
        <input type="text" id="description" required name="description" value="<?php echo $courserow['description']; ?>"><br><br>
        <input type="submit" value="Submit" name="Submit">
</div>
    </form>
</div>
<?php
include 'adminfooter.php';
?>
</html>