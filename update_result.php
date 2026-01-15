<?php
session_start();
require_once 'config.php';

$message = "";
  
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $marks = $_POST['marks'] ?? '';

    if (empty($username) || empty($subject) || empty($marks)) {
        $message = "Please fill in all fields.";
    } else {
        $sql = "SELECT * FROM results WHERE username = ? AND subject = ?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $username, $subject);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $update_sql = "UPDATE results SET marks = ? WHERE username = ? AND subject = ?";
            $update_stmt = mysqli_prepare($link, $update_sql);
            mysqli_stmt_bind_param($update_stmt, "iss", $marks, $username, $subject);
            if (mysqli_stmt_execute($update_stmt)) {
                $message = "Result updated successfully!";
            } else {
                $message = "Error updating record: " . mysqli_error($link);
            }
            mysqli_stmt_close($update_stmt);
        } else {
            $message = "Record for username '$username' and subject '$subject' not found.";
        }

        mysqli_stmt_close($stmt);
    }
}

mysqli_close($link);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Result</title>
</head>
<body>
    <h2>Update Student Result</h2>
    <form method="post">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Subject:</label><br>
        <input type="text" name="subject" required><br><br>

        <label>Marks:</label><br>
        <input type="number" name="marks" required><br><br>

        <input type="submit" value="Update Result">
    </form>

    <p><?php echo $message; ?></p>

    <form action="Teacher_loginpage.php" method="post">
        <input type="submit" value="Back">
    </form>
</body>
</html>
