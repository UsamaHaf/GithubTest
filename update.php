<?php

include 'config.php';

if (isset($_POST['update'])) {

    // Get form data
    $id = $_POST['id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    // Update Query
    $sql = "UPDATE students
            SET name = '$name',
                phone = '$phone',
                email = '$email'
            WHERE id = $id";

    // Execute Query
    if (mysqli_query($connection, $sql)) {

        header("Location: students.php?msg=updated");
        exit();

    } else {

        header("Location: students.php?msg=error");
        exit();

    }

}

?>