
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

    <h2>Student Registration Form</h2>

    <form action="testcon.php" method="POST">

        Student Name:
        <input type="text" name="name" required>
        <br><br>

        Email:
        <input type="email" name="email" required>
        <br><br>

        Department:
        <input type="text" name="department" required>
        <br><br>

        <button type="submit" name="submit">
            Save Student
        </button>

    </form>

</body>
</html>
