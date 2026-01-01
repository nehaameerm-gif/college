<?php include ('header.php');?>
<?php
include('connect.php');
$sql="SELECT *FROM about";
$result =mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);?>
<!DOCTYPE html>
<html>
    <link rel="stylesheet" href="./assets/css/style.css">
    <div class="abouttext">
<h4 style="text-align: center;"><?php echo $row['title'];?></h4>
</div>
<div class="aboutimage">
<img src="admin/uploads/<?php echo $row ['image'];?>">
</div>
<p class="aboutp">
<?php echo $row['description'];?>
</p>
<?php include ('footer.php');?>
</html>