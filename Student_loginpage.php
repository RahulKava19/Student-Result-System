<?php
session_start();
include "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM students WHERE username = ? AND password = ?";
    $stmt = $link->prepare($query);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $_SESSION['username'] = $username;
    } else {
        $error = "Invalid login!";
    }
}

if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];

    $sql = "SELECT sd.name, r.subject, r.marks
            FROM results r
            JOIN student_details sd ON r.username = sd.username
            WHERE r.username = ?";

    $stmt = $link->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo "<h2>Results for $username, " . htmlspecialchars($row['name']) . "</h2>";

        echo "<table border='1'><tr><th>Subject</th><th>Marks</th></tr>";
        
        echo "<tr><td>" . htmlspecialchars($row['subject']) . "</td><td>" . htmlspecialchars($row['marks']) . "</td></tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr><td>" . htmlspecialchars($row['subject']) . "</td><td>" . htmlspecialchars($row['marks']) . "</td></tr>";
        }
        echo "</table><br>";
    } else {
        echo "No results found.";
    }

    echo "<br><a href='index.php?logout=true'>Logout</a>";
    exit();
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}
?>

<?php if (!isset($_SESSION['username'])): ?>
    <h2>Student Login</h2>
    <form method="POST" action="">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <input type="submit" value="Login">
    </form>
    <p style="color:red;"><?php echo $error ?? ""; ?></p>
<?php endif; ?>
