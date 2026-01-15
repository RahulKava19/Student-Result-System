<?php
session_start();
require_once 'config.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $subject = $_POST['subject'] ?? '';

    if (empty($username) || empty($subject)) {
        $message = "username and subject is required.";
    } else {
        $check_sql = "SELECT * FROM results WHERE username = ? AND subject = ?";
        $check_stmt = mysqli_prepare($link, $check_sql);
        mysqli_stmt_bind_param($check_stmt, "ss", $username, $subject);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $delete_sql = "DELETE FROM results WHERE username = ? AND subject = ?";
            $delete_stmt = mysqli_prepare($link, $delete_sql);
            mysqli_stmt_bind_param($delete_stmt, "ss", $username, $subject);

            if (mysqli_stmt_execute($delete_stmt)) {
                $message = "Result deleted successfully.";
            } else {
                $message = "Error deleting result: " . mysqli_error($link);
            }

            mysqli_stmt_close($delete_stmt);
        } else {
            $message = "No result found for this student and subject.";
        }

        mysqli_stmt_close($check_stmt);
    }
}

mysqli_close($link);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Result</title>
</head>
<body>
    <h2>Delete Student Result</h2>
    <form method="post">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Subject:</label><br>
        <input type="text" name="subject" required><br><br>

        <input type="submit" value="Delete Result">
    </form>

    <p><?php echo $message; ?></p>

    <form action="Teacher_loginpage.php" method="post">
        <input type="submit" value="Back">
    </form>
</body>
</html>
