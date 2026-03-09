<?php
include "config.php";

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "INSERT INTO clients (name,email,phone,address,created_at)
VALUES ('$name','$email','$phone','$address',NOW())";

    $conn->query($sql);

    header("location:index.php");
}
?>

<form method="POST">

    Name <br>
    <input type="text" name="name"><br>

    Email <br>
    <input type="text" name="email"><br>

    Phone <br>
    <input type="text" name="phone"><br>

    Address <br>
    <input type="text" name="address"><br><br>

    <button name="submit">Save</button>

</form>