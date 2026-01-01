<?php
session_start();
if(!isset($_SESSION['username'])){
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
   <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php
    include './adminheader.php';
    ?>
    <div class="container">
    <h2>COURSES</h2>
    <table>
        <thead>
            <tr>
                <th>SL NO</th>
                <th>Course name</th>
                <th>Fees</th>
                <th>Duration</th>
                <th>Descripton</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>

            <?php
            include '../connect.php';
            $sql = "SELECT * FROM courses";
            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {

                    ?>
                    <tr>
                        <td><?php echo $row["id"]; ?></td>
                        <td><?php echo $row["course_name"]; ?></td>
                        <td><?php echo $row["fees"]; ?></td>
                        <td><?php echo $row["duration"]; ?></td>
                        <td><?php echo $row["description"]; ?></td>
                        <td>
                             <div class="edbtn">
                              <div class="edit">  <a type="button" href="edit_course.php?id=<?php echo $row['id'];?>"><button>Edit</button></a></div>
                       <div class="delete"> <a type="button" href="delete_course.php?id=<?php echo $row['id'];?>"><button>Delete</button></a></div></td></div>
                    </tr>
                    
                    <?php
                }
            }
            mysqli_close($conn)
            ?>
        </tbody>
    </table>
    </div>
    <?php
    include './adminfooter.php'
        ?>
</body>

</html>