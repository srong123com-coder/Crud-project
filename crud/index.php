<?php
include "config.php";
?>

<!DOCTYPE html>
<html>

<head>

    <title>List of Clients</title>

    <style>
        body {
            font-family: Arial;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        th {
            background: #f2f2f2;
        }

        .btn {
            padding: 5px 10px;
            text-decoration: none;
            color: white;
            border-radius: 3px;
        }

        .edit {
            background: blue;
        }

        .delete {
            background: red;
        }

        .new {
            background: green;
            padding: 10px;
        }
    </style>

</head>

<body>

    <h2>List of Clients</h2>

    <a class="btn new" href="create.php">New Client</a>

    <br><br>

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Created At</th>
            <th>Action</th>
        </tr>

        <?php

        $sql = "SELECT * FROM clients";
        $result = $conn->query($sql);

        while ($row = $result->fetch_assoc()) {

            echo "
<tr>
<td>$row[id]</td>
<td>$row[name]</td>
<td>$row[email]</td>
<td>$row[phone]</td>
<td>$row[address]</td>
<td>$row[created_at]</td>

<td>
<a class='btn edit' href='edit.php?id=$row[id]'>Edit</a>
<a class='btn delete' href='delete.php?id=$row[id]'>Delete</a>
</td>

</tr>

";
        }

        ?>

    </table>

</body>

</html>