<?php
session_start();
if(!isset($_SESSION["username"])) {
    header('Location: index.php');
    exit;
}

include('../connect.php');
$sql='SELECT COUNT(id) FROM courses';
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$sql= 'SELECT COUNT(id) FROM marklist';
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="dashbord">
<div class="admin">  
    <h1>WELCOME TO ADMIN DASHBOARD</h1>

    <h4>Number Of Courses :<?php echo $row['COUNT(id)'];?></h4>
    <div class="buttons">
    <a href="add_course.php"><button class="add-course"> <i class="fa-solid fa-plus"></i> ADD COURSE</button></a><br><br>
    <a href="course_list.php"><button class="course-list"><i class="fa-solid fa-list"></i>COURSE LIST</button></a><br><br>
    <a href="add_marks.php"><button class="add-marks"><i class="fa-solid fa-check"></i>ADD MARKS</button></a><br><br>
      <a href="list_marks.php"><button class="list-marks"><i class="fa-solid fa-list-ul"></i>LIST MARKS</button></a><br><br>
       <a href="edit_about.php"><button class="edit-about"><i class="fa-solid fa-gear"></i>EDIT ABOUT</button></a>
     
</div>
     
</div>
</body>
</html>