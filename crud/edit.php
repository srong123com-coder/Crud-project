<?php
include "config.php";

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM clients WHERE id=$id");

$row = $result->fetch_assoc();

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "UPDATE clients SET
name='$name',
email='$email',
phone='$phone',
address='$address'
WHERE id=$id";

    $conn->query($sql);

    header("location:index.php");
}

?>

<form method="POST">

    Name <br>
    <input type="text" name="name" value="<?php echo $row['name']; ?>"><br>

    Email <br>
    <input type="text" name="email" value="<?php echo $row['email']; ?>"><br>

    Phone <br>
    <input type="text" name="phone" value="<?php echo $row['phone']; ?>"><br>

    Address <br>
    <input type="text" name="address" value="<?php echo $row['address']; ?>"><br><br>

    <button name="submit">Update</button>

</form>