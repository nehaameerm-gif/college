<?php
include('connect.php');
?>

<!DOCTYPE html>
<html>
<head>
    <link href="./assets/css/style.css" rel="stylesheet">
    <title>Marks List</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 6px;
        }
    </style>
</head>

<body>
    <?php
include('header.php');
  ?>
<div class="marklabel">
<h4>Marks List</h4>

<form action=" " method="post">
    <label>Select Course</label>
    <select name="course">
        <option value="0">Select Course</option>

        <?php
        $sql = "SELECT * FROM courses";
        $courseResult = mysqli_query($conn, $sql);

        if (mysqli_num_rows($courseResult) > 0) {
            while ($row = mysqli_fetch_assoc($courseResult)) {
        ?>
            <option value="<?php echo $row['id']; ?>"
                <?php
                if (isset($_POST['course']) && $_POST['course'] == $row['id']) {
                    echo "selected";
                }
                ?>>
                <?php echo $row['course_name']; ?>
            </option>
        <?php
            }
        }
        ?>
    </select>

    <label>Search by Student Name</label>
    <input type="text" name="studentname"
           value="<?php echo isset($_POST['studentname']) ? $_POST['studentname'] : ''; ?>"
           placeholder="Enter student name">

    <input type="submit" name="submit" value="Search">
</form>
    </div>
<br>

<?php
if (isset($_POST['submit'])) {

    $course_id   = $_POST['course'];
    $studentname = trim($_POST['studentname']);

    $conditions = [];

    if ($course_id != 0) {
        $conditions[] = "marklist.course_id = '$course_id'";
    }

    if ($studentname != "") {
        $conditions[] = "marklist.student_name LIKE '%$studentname%'";
    }

    $sql = "SELECT marklist.*, courses.course_name
            FROM marklist
            JOIN courses ON marklist.course_id = courses.id";

    if (!empty($conditions)) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
?>
<div class="tableresults">
<table>
    <tr>
        <th>SI NO</th>
        <th>Course</th>
        <th>Student Name</th>
        <th>Semester</th>
        <th>Subject 1</th>
        <th>Subject 2</th>
        <th>Subject 3</th>
        <th>Subject 4</th>
        <th>Subject 5</th>
        <th>Subject 6</th>
    </tr>

<?php
$i = 1;
while ($row = mysqli_fetch_assoc($result)) {
?>
    <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo $row['course_name']; ?></td>
        <td><?php echo $row['student_name']; ?></td>
        <td><?php echo $row['semester']; ?></td>
        <td><?php echo $row['subject1']; ?></td>
        <td><?php echo $row['subject2']; ?></td>
        <td><?php echo $row['subject3']; ?></td>
        <td><?php echo $row['subject4']; ?></td>
        <td><?php echo $row['subject5']; ?></td>
        <td><?php echo $row['subject6']; ?></td>
    </tr>
<?php } ?>

</table>
</div>
<?php
    } else {
        echo "<b>No Marks Found</b>";
    }
}
?>

</body>
<?php
include('footer.php');
  ?>
</html>