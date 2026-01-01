<?php
session_start();
if(!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
include('../connect.php');
$query = "SELECT  marklist.*, courses.course_name FROM marklist JOIN courses ON marklist.course_id=courses.id";
$result = mysqli_query($conn, $query);
?>
<style>
    table, th, td{
        border: 1px solid black;
    }
</style>
<html>
    <link rel="stylesheet" href="../assets/css/style.css">
    <head>
 <?php
    include './adminheader.php'
        ?>
    </head>
    <div class="container">
    <h2>MARK LIST</h2>
    <table>
        <tr>
            <th>sl no</th>
            <th>Courses</th>
            <th>Semester</th>
            <th>Student Name</th>
            <th>subject 1</th>
            <th>subject 2</th>
            <th>subject 3</th>
            <th>subject 4</th>
            <th>subject 5</th>
            <th>subject 6</th>
            <th>Manage</th>
        </tr>
        <?php
        $i=1;
        while($row = mysqli_fetch_assoc($result)) {?>
        <tr>
            <td><?php echo $i++; ?></td>       
    <td>    <?php echo $row["course_name"];?></td>
        <td><?php echo $row["semester"]; ?></td>
        <td><?php echo $row["student_name"]; ?></td>
        <td><?php echo $row["subject1"]; ?></td>
        <td><?php echo $row["subject2"]; ?></td>
        <td><?php echo $row["subject3"]; ?></td>
        <td><?php echo $row["subject4"]; ?></td>
        <td><?php echo $row["subject5"]; ?></td>
        <td><?php echo $row["subject6"]; ?></td>
        <td>
            <div class="edbtn">
            <div class="edit"><a href="edit_marks.php?id=<?php echo $row['id']; ?>"><button>Edit</button></a></div>
        <div class="delete"><a href="delete_marks.php?id=<?php echo $row['id']; ?>"><button>Delete</button></a></div></td></div>
        </tr>
        <?php }
        ?>
    </table>
        </div>
         <?php
    include './adminfooter.php'
        ?>
</html>