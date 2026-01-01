<?php
$conn=mysqli_connect("localhost","root","","college");
if(!$conn){
    die("connection failed:". mysqli_connect_error());
}
