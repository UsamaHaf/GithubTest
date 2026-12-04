<?php

// Include database connection
include 'config.php';

// Check success/error message
$message = "";
$messageColor = "";
$errors = [];

if (isset($_GET['errors']) && is_array($_GET['errors'])) {
    $errors = $_GET['errors'];
}

if (isset($_GET['msg'])) {

    if ($_GET['msg'] == 'added') {
        $message = "Student Record Added Successfully!";
        $messageColor = "green";

    } elseif ($_GET['msg'] == 'updated') {
        $message = "Student Record Updated Successfully!";
        $messageColor = "green";

    } elseif ($_GET['msg'] == 'deleted') {
        $message = "Student Record Deleted Successfully!";
        $messageColor = "green";

    } elseif ($_GET['msg'] == 'error') {
        $message = "Something went wrong!";
        $messageColor = "red";
    }

}
?>


<!DOCTYPE html>
<html>

    <head>
        <title>1st PHP Form Practice</title>
    </head>

    <body>

        <h2>Insert Students</h2>
        <!-- Success / Error Message -->
        <?php
        if ($message != "") {

            echo "<p style='color:$messageColor;'>
                  $message
                  </p>";
        }
        ?>
        <!-- Validation Errors -->
        <?php
        if (!empty($errors)) {

            echo "<h3 style='color:red;'>Please correct these errors:</h3>";

            foreach ($errors as $error) {

                echo "<p style='color:red;'>";
                echo htmlspecialchars($error);
                echo "</p>";

            }
        }
        ?>
        <!-- Student Registration Form -->
        <form action="insert.php" method="POST">

            <input name="name" type="text"
            placeholder="Enter Name" >

            <br><br>

            <input name="phone" type="text"
            placeholder="Enter Phone Number" >

            <br><br>

            <input name="email" type="email"
            placeholder="Enter Email Address" >

            <br><br>

            <input name="password" type="password"
            placeholder="Enter Password" >

            <br><br>

            <button type="submit" name="submit">
                Save Student
            </button>

        </form>
    </body>
</html>
