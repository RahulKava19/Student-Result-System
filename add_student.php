<?php
session_start();
include "config.php";

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $name = $_POST['name'];
    $division = $_POST['division'];

    if (strlen($password) < 6) {
        $message = "Invalid password: must be at least 6 characters.";
    } else {
        $checkQuery = "SELECT * FROM students WHERE username = ?";
        $stmt = $link->prepare($checkQuery);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "Username already exists!";
        } else {
            $query1 = "INSERT INTO students (username, password) VALUES (?, ?)";
            $stmt1 = $link->prepare($query1);
            $stmt1->bind_param("ss", $username, $password);

            if ($stmt1->execute()) {
                $query2 = "INSERT INTO student_details (username, name, division) VALUES (?, ?, ?)";
                $stmt2 = $link->prepare($query2);
                $stmt2->bind_param("sss", $username, $name, $division);
                $stmt2->execute();

                $message = "Student and details added successfully!";
            } else {
                $message = "Error: Can't add student.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>
    <h2>Add New Student</h2>
    <form method="post">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <label>Full Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Division:</label><br>
        <select name="division" required>
            <option value="">Select Division</option>
            <option value="A">A</option>
            <option value="B">B</option>
        </select><br><br>

        <input type="submit" value="Add Student">
    </form>
<br>
    <form method="post" action="Teacher_loginpage.php">
        <input type="submit" value="Back">
    </form>

    <?php if ($message): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>
</body>
</html>
