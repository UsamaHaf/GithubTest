<?php

include 'config.php';

if (isset($_POST['delete'])) {

    // Get Student ID
    $id = $_POST['id'];

    // Delete Query
    $sql = "DELETE FROM students WHERE id = $id";

    // Execute Query
    if (mysqli_query($connection, $sql)) {

        header("Location: students.php?msg=deleted");
        exit();

    } else {

        header("Location: students.php?msg=error");
        exit();

    }

}

?>