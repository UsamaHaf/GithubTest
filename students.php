
<?php

// Include database connection
include 'config.php';

// Search variable
$search = "";

// Fetch students from database

if (isset($_GET['search'])) {

    $search = trim($_GET['search']);

    // Escape search input
    $safeSearch = mysqli_real_escape_string($connection, $search);

    // Search Query
    $sql = "SELECT * FROM students
            WHERE name LIKE '%$safeSearch%'
            OR phone LIKE '%$safeSearch%'
            OR email LIKE '%$safeSearch%'";

} else {

    // Fetch all students
    $sql = "SELECT * FROM students";

}

// Execute Query
$result = mysqli_query($connection, $sql);

// Store records in PHP array
if ($result) {

    $students = mysqli_fetch_all($result, MYSQLI_ASSOC);

} else {

    die("Query Failed: " . mysqli_error($connection));

}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Student Management System</title>
</head>

<body>

    <h2>All Students Records</h2>

    <hr>

    <!-- Search Student Form -->

    <form action="students.php" method="GET">

        <input
            type="text"
            name="search"
            placeholder="Search Name, Phone or Email"
            value="<?php echo htmlspecialchars($search); ?>">

        <button type="submit">
            Search Student
        </button>

        <a href="students.php">Clear Search</a>

    </form>

    <br>

    <!-- Display Students Records -->

    <table border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($students as $row) { ?>

            <tr>

                <td>
                    <?php echo $row['id']; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['name']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['phone']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['email']); ?>
                </td>

                <td>

                    <!-- Edit Button -->

                    <a href="edit.php?id=<?php echo $row['id']; ?>">
                        Edit
                    </a>

                    |

                    <!-- Delete Button -->

                    <form action="delete.php" method="POST"
                    style="display:inline;">

                        <input type="hidden" name="id"
                        value="<?php echo $row['id']; ?>">

                        <button type="submit" name="delete"
                        onclick="return confirm('Are you sure you want to delete this student?')">

                            Delete

                        </button>

                    </form>

                </td>

            </tr>

        <?php } ?>

        <?php if (empty($students)) { ?>

            <tr>
                <td colspan="5">No Records Found!</td>
            </tr>

        <?php } ?>

    </table>

</body>

</html>
