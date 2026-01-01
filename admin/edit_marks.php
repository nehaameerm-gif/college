<?php
session_start();
include('../connect.php');

/* SESSION CHECK */
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

/* ID CHECK */
if (!isset($_GET['id'])) {
    header('Location: list_marks.php');
    exit;
}

$markid = $_GET['id'];
if($markid==""){
    header("Location: list_marks.php");
     exit;
}

/* FETCH MARK DATA */
$query = "SELECT * FROM marklist WHERE id='$markid'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

/* FETCH COURSES */
$courseQuery = "SELECT * FROM courses";
$courseResult = mysqli_query($conn, $courseQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Marks</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include './adminheader.php'; ?>

<div class="editmarks">
    <h2>EDIT MARKS</h2>

    <form method="post">

        <!-- COURSE -->
        <label>Select Course</label>
        <select name="course" required>
            <option value="">Select Course</option>
            <?php while ($course = mysqli_fetch_assoc($courseResult)) { ?>
                <option value="<?= $course['id']; ?>"
                    <?= ($course['id'] == $row['course_id']) ? 'selected' : ''; ?>>
                    <?= $course['course_name']; ?>
                </option>
            <?php } ?>
        </select>

        <br><br>

        <!-- SEMESTER -->
        <label>Select Semester</label>
        <select name="semester" required>
            <?php for ($i = 1; $i <= 6; $i++) { ?>
                <option value="<?= $i ?>" <?= ($row['semester'] == $i) ? 'selected' : ''; ?>>
                    Semester <?= $i ?>
                </option>
            <?php } ?>
        </select>

        <br><br>

        <!-- STUDENT NAME -->
        <label>Student Name</label>
        <input type="text" name="studentname"
               value="<?= htmlspecialchars($row['student_name']); ?>" required>

        <br><br>

        <!-- SUBJECTS -->
        <?php for ($i = 1; $i <= 6; $i++) { ?>
            <label>Subject <?= $i ?></label>
            <input type="text" name="subject<?= $i ?>"
                   value="<?= htmlspecialchars($row['subject'.$i]); ?>" required>
            <br><br>
        <?php } ?>

        <input type="submit" name="submit" value="Update Marks">
    </form>
</div>

<?php
/* UPDATE DATA */
if (isset($_POST['submit'])) {

    $course_id   = $_POST['course'];
    $semester    = $_POST['semester'];
    $studentname = $_POST['studentname'];
    $subject1    = $_POST['subject1'];
    $subject2    = $_POST['subject2'];
    $subject3    = $_POST['subject3'];
    $subject4    = $_POST['subject4'];
    $subject5    = $_POST['subject5'];
    $subject6    = $_POST['subject6'];

    $updateSql = "UPDATE marklist SET
        course_id   = '$course_id',
        student_name= '$studentname',
        semester    = '$semester',
        subject1    = '$subject1',
        subject2    = '$subject2',
        subject3    = '$subject3',
        subject4    = '$subject4',
        subject5    = '$subject5',
        subject6    = '$subject6'
        WHERE id    = '$markid'";

    if (mysqli_query($conn, $updateSql)) {
        header("Location: list_marks.php");
        exit;
    } else {
        die(mysqli_error($conn));
    }
}
?>

<?php include './adminfooter.php'; ?>

</body>
</html>
