<!DOCTYPE html>
<html>
<head>
   <link href="./assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php
    include 'header.php';
    ?>
    <div class="courses">
    <h2>COURSES</h2>
    <table>
        <thead>
            <tr>
                <th>SL NO</th>
                <th>Course name</th>
                <th>Fees</th>
                <th>Duration</th>
                <th>Descripton</th>
            </tr>
        </thead>
        <tbody>

            <?php
            include 'connect.php';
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
                    </tr>
                    <?php
                }
            }
            mysqli_close($conn);
            ?>
        </tbody>
    </table>
        </div>
    <?php
    include 'footer.php'
        ?>
</body>

</html>