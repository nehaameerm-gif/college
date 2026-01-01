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
if (isset($_POST['Submit'])) {
    $coursename = $_POST['courses_name'];
    $duration = $_POST['duration'];
    $fees = $_POST['fees'];
    $description = $_POST['description'];
    $sql = "INSERT INTO `courses` (`course_name`, `duration`, `fees`, `description`) VALUES ('$coursename','$duration','$fees','$description')";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo "Data inserted successfully";
    } else {
        die(mysqli_error($conn));
    }
}

?>
<html lang="eng"><link rel="stylesheet" href="../assets/css/style.css">

<div class="form">
    <h2>ADD COURSE</h2>
    <form action="" method="post">
        <div class="subform">
        <label for="coursename">Coursename:</label><br>
        <input type="text" id="courses_name" required name="courses_name"><br>
        <label for="duration">Duration:</label><br>
        <input type="text" id="duration" required name="duration"><br><br>
        <label for="fees">fees:</label><br>
        <input type="text" id="fees"required name="fees"><br><br>
        <label for="description">description:</label><br>
       
        <input type="textarea" id="description" required name="description" rows="5" cols="5"><br><br>
<div class="formbtn">
        <input type="submit" value="Submit" name="Submit">
</div>
    </form>
</div>
</div>
<?php
include 'adminfooter.php';
?>
</html>