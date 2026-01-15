<?php
session_start();
include "config.php";

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $subject = $_POST['subject'];
    $marks = $_POST['marks'];

    $check_student = "SELECT * FROM students WHERE username = ?";
    $stmt_student = mysqli_prepare($link, $check_student);
    mysqli_stmt_bind_param($stmt_student, "s", $username);
    mysqli_stmt_execute($stmt_student);
    mysqli_stmt_store_result($stmt_student);

    if (mysqli_stmt_num_rows($stmt_student) === 0) {
        $message = "No student found.";
    } else {
        $check_result = "SELECT * FROM results WHERE username = ? AND subject = ?";
        $stmt_result = mysqli_prepare($link, $check_result);
        mysqli_stmt_bind_param($stmt_result, "ss", $username, $subject );
        mysqli_stmt_execute($stmt_result);
        mysqli_stmt_store_result($stmt_result);

        if (mysqli_stmt_num_rows($stmt_result) > 0) {
            $message = "Result is already added for this subject.";
        } else {
            $insert = "INSERT INTO results (username, subject, marks) VALUES (?, ?, ?)";
            $stmt_insert = mysqli_prepare($link, $insert);
            mysqli_stmt_bind_param($stmt_insert, "ssi", $username, $subject, $marks);

            if (mysqli_stmt_execute($stmt_insert)) {
                $message = "Result added successfully!";
            } else {
                $message = " Error : Can't add result";
            }

            mysqli_stmt_close($stmt_insert);
        }

        mysqli_stmt_close($stmt_result);
    }

    mysqli_stmt_close($stmt_student);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Result</title>
</head>
<body>
    <h2>Add Student Result</h2>

    <form method="post">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>
       
        <label>Subject:</label><br>
        <input type="text" name="subject" required><br><br>

        <label>Marks:</label><br>
        <input type="text" name="marks" required><br><br>

        <input type="submit" value="Add Result">
    </form>

    <p><?php echo $message; ?></p>

    <form action="Teacher_loginpage.php" method="post">
        <input type="submit" value="Back">
    </form>
</body>
</html>
