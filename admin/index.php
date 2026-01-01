<?php
session_start();
include('../connect.php');
if(isset($_POST['username'])&& isset($_POST['password'])){
    $username =$_POST['username'];
    $password =$_POST['password'];

    $sql="SELECT *FROM admin WHERE username='$username' AND password='$password'";
    $result=mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0){
        $_SESSION['username']=$username;
        header('Location: dashboard.php');
        exit;
    }else{
        $error= 'Invalid username or password';
    }
}
if(isset($_SESSION['username'])){
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="login">

<form action="" method="post">
    <div class="log">
<div class="username">
<label for="username">Username: </label>
<br>
<input type="text" id="username" name="username" required>
</div>
<br>
<div class="password">
<label for="password">Password: </label>
<br>
<input type="password" id="password" name="password" required>
</div>
<br>
<div class="sbmtbtn">
<button type="submit">Login</button>
</div>
</div>
</form>
<?php if(isset($error)){ ?>
    <p style="color: red;"><?php echo $error ; ?></p>
    <?php } ?>
</body>
</html>