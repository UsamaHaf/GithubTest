
<?php

include 'config.php';

if (isset($_POST['submit'])) {

    // Get form data
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);  

    // Create errors array
    $errors = [];

    // Empty Fields Validation
    if ($name == "" || $phone == "" || $email == "" || $password =="") {
        $errors[] = "All fields are required.";
    }

    // Email Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // Phone Validation
    if (!preg_match("/^[0-9]{11}$/", $phone)) {
        $errors[] = "Phone number must contain exactly 11 digits.";
    }
    // Passowrd Validation
    if (strlen($password) < 8 ||
        !preg_match("/[A-Z]/", $password) ||
        !preg_match("/[a-z]/", $password) ||
        !preg_match("/[0-9]/", $password)) {
        $errors[] = "Password needs 8+ characters, uppercase, lowercase and a number.";
    }

    // Check Errors
    if (!empty($errors)) {

        // Redirect errors to index.php
        $queryString = http_build_query([
            'errors' => $errors
        ]);

        header("Location: index.php?" . $queryString);
        exit();

    } else {

        // Escape values
        $name = mysqli_real_escape_string($connection, $name);
        $phone = mysqli_real_escape_string($connection, $phone);
        $email = mysqli_real_escape_string($connection, $email);
        $password = mysqli_real_escape_string($connection, $password);

        // Insert Query
        $sql = "INSERT INTO students (name, phone, email, password)
                VALUES ('$name', '$phone', '$email', '$password')";

        // Execute Query
        if (mysqli_query($connection, $sql)) {

            header("Location: index.php?msg=added");
            exit();

        } else {

            header("Location: index.php?msg=error");
            exit();

        }
    }
}
?>
