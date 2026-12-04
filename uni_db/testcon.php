
<?php

// Include Database Connection
include 'config.php';

if (isset($_POST['submit'])) {

    // Get Form Data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];

    // Insert Query
    $sql = "INSERT INTO students
            (name, email, department)
            VALUES ('$name', '$email', '$department')";

    // Execute Query
    if (mysqli_query($conn, $sql)) {

        echo "Student Record Inserted Successfully!";

    } else {

        echo "Error: " . mysqli_error($conn);

    }
}

?>