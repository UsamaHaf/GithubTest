<?php

include 'config.php';

// Get ID from URL
$id = $_GET['id'];

// Fetch student record
$sql = "SELECT * FROM students WHERE id = $id";

$result = mysqli_query($connection, $sql);

// Fetch record
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Student Record Not Found!");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>

<body>

    <h2>Update Student Record</h2>

    <form action="update.php" method="POST">

        <input type="hidden" name="id"
        value="<?php echo $student['id']; ?>">

        <input type="text" name="name"
        value="<?php echo htmlspecialchars($student['name']); ?>"
        required>

        <br><br>

        <input type="text" name="phone"
        value="<?php echo htmlspecialchars($student['phone']); ?>"
        required>

        <br><br>

        <input type="email" name="email"
        value="<?php echo htmlspecialchars($student['email']); ?>"
        required>

        <br><br>

        <button type="submit" name="update">
            Update Student
        </button>

    </form>

</body>
</html>