<?php
session_start();
if(!isset($_SESSION['username'])){
    header('Location: index.php');
    exit;
}
include('../connect.php');
?>
<html>
    <?php
    include './adminheader.php'
        ?>
    <link rel="stylesheet" href="../assets/css/style.css">
    <?php
    $sql="SELECT *FROM courses";
    $result=mysqli_query($conn,$sql);
    ?>
    <h2>ADD MARKS</h2>
    <div class="addmrksfrm">
    <form action="" method="post">
        
    <select name="course">
        <label for="course">Select Course</label>
        <option value="0">Select Course</option>
        <?php
        while($row = mysqli_fetch_assoc($result)){
            echo"<option value='" . $row['id']."'>" . $row['course_name']."</option>";
        
        }
        ?>
        </select>
        <label for="semester"></label>
        <select name="semester">
        <option value="0">Select Semester</option>
        <option value="1">Semester 1</option>
        <option value="2"> Semester 2</option>
        <option value="3"> Semester 3</option>
        <option value="4"> Semester 4</option>
        <option value="5"> Semester 5</option>
        <option value="6"> Semester 6</option> 
    </select><br><br>
    <label for="studentname">Enter Student Name</label>
    <input type="text" id="studentname" required="required" name="studentname"><br><br>
    <label for="subject1">Subject 1</label>
    <input type="text" id="subject1" required="required" name="subject1"><br><br>
    <label for="subject2">Subject 2</label>
    <input type="text" id="subject2" required="required" name="subject2"><br><br>
    <label for="subject3">Subject 3</label>
    <input type="text" id="subject3" required="required" name="subject3"><br><br>
    <label for="subject4">Subject 4</label>
    <input type="text" id="subject4" required="required" name="subject4"><br><br>
    <label for="subject5">Subject 5</label>
    <input type="text" id="subject5" required="required" name="subject5"><br><br>
    <label for="subject6">Subject 6</label>
    <input type="text" id="subject6" required="required" name="subject6"><br><br>
    <div class="addsub">
    <input type="submit" name="submit" value="submit">    
    </div> 
    </form>
    </div>
</html>
<?php
if (isset($_REQUEST['submit'])){
$course_id= $_POST['course'];
$semester =$_POST['semester'];
$subject1=$_POST['subject1'];
$studentname =$_POST['studentname'];
$subject2 =$_POST['subject2'];
$subject3 =$_POST['subject3'];
$subject4 =$_POST['subject4'];
$subject5 =$_POST['subject5'];
$subject6 =$_POST['subject6'];
$sql ="INSERT INTO`marklist`(`course_id`, `student_name`, `semester`, `subject1`, `subject2`, `subject3`, `subject4`, `subject5`,`subject6`)
VALUES('$course_id', '$studentname', '$semester','$subject1', '$subject2', '$subject3', '$subject4', '$subject5', '$subject6')";
$result= mysqli_query($conn, $sql);
If ($result) {
echo "Data Inserted Successfully";
}else {
die(mysqli_error($conn));
}
}
?> 
<?php
    include './adminfooter.php'
        ?>