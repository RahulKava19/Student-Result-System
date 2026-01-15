<?php
session_start();
require('config.php');

$inputs = [];
$errors = [];

$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
$name = trim($name);
$inputs['name'] = $name;

if (empty($name)) {
    $errors['name'] = "Name is required.";
}
else if (filter_var($name, FILTER_VALIDATE_INT) !== false) {
    $errors['name'] = "Name cannot be numbers only.";
}

$password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);
$password = trim($password);
$inputs['password'] = $password;

if (empty($password)) {
    $errors['password'] = "Password is required.";
} elseif (strlen($password) < 6) {
    $errors['password'] = "Password must be at least 6 characters long.";
}

$role = $_POST['role'] ?? '';
$inputs['role'] = $role;

if (empty($role)) {
    $errors['role'] = 'Please select a role.';
}

if (empty($errors)) {
    $table = ($role === 'teacher') ? 'Teacher' : 'Students';

    $query = "SELECT * FROM $table WHERE username = ? AND password = ?";
    $stmt = mysqli_prepare($link, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $name, $password);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) === 1) {
            if ($role === 'teacher') {
                header("Location: Teacher_loginpage.php");
            } else {
                $_SESSION['username'] = $name;
                header("Location: student_loginpage.php");
            }
            exit();
        } else {
            $errors['name'] = 'Invalid username or password.';
        }

        mysqli_stmt_close($stmt);
    } else {
        die('Database error: ' . mysqli_error($link));
    }
}

$_SESSION['inputs'] = $inputs;
$_SESSION['errors'] = $errors;
header("Location: get.php");
exit();
