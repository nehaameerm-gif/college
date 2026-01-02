
<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
       <link href="./assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php
    include 'header.php';
    ?>
<div class="ctt">
    <div class="subctt">
<h1 class="ctth1">Contact Us</h1>
<p >Have any questions or want to work with us?<br>Feel free to send a message.We reply fast...</p>
<h3>Contact information</h3>
<ul class="cttlists"><li>Email:abc@gmail.com</li>
<li>Phone:9075272887</li>
<li>Address:500 Terry Francine Street San Francisco, CA 94158 Tel: 123-456-7890 info@mysite.com</li>
</ul>
</div>
<div class="cttform">
<form method="post">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email_address" placeholder="Email Address" required>
    <input type="text" name="phone_number" placeholder="Phone Number" required>
    <textarea name="description" placeholder="Your Message" required></textarea>
    <input type="submit" name="submit" value="Send Message">
</form>
</div>
</div>
</body>
<?php
include('connect.php');

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $phone_number = $_POST['phone_number'];
    $email_address = $_POST['email_address'];
    $description = $_POST['description'];

    $sql = "INSERT INTO contact (name, phone_number, email_address, description)
            VALUES ('$name', '$phone_number', '$email_address', '$description')";

    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green;'>Message sent successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>
<?php
    include 'footer.php';
    ?>
</html>

