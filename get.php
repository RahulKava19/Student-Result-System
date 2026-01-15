<?php
session_start();

$inputs = $_SESSION['inputs'] ?? ['name' => '', 'password' => '', 'role' => ''];
$errors = $_SESSION['errors'] ?? ['name' => '', 'password' => '', 'role' => ''];

unset($_SESSION['inputs'], $_SESSION['errors']);
?>    

<form action="post.php" method="post">
    <header>
        <h1>Login now</h1>
        <p>Please fill in the details below</p>
    </header>

    <div> 
        <label for="role">Login as:</label>
        <select name="role" id="role">
            <option value="">Role</option>
            <option value="student" <?php echo ($inputs['role'] === "student") ? "selected" : ""; ?>>Student</option>
            <option value="teacher" <?php echo ($inputs['role'] === "teacher") ? "selected" : ""; ?>>Teacher</option>
        </select>
        <small><?php echo $errors['role'] ?? '' ?></small>
    </div>
    <br>

    <div>
        <label for="name">Username:</label>
        <input type="text" name="name" id="name" placeholder="Enter Valid Username" value="<?php echo htmlspecialchars($inputs['name']) ?>">
        <small><?php echo $errors['name'] ?? '' ?></small>
    </div>
    <br>

    <div>
        <label for="password">Password:</label>
        <input type="password" name="password" id="password" placeholder="Enter Valid Password" value="<?php echo htmlspecialchars($inputs['password']) ?>">
        <small><?php echo $errors['password'] ?? '' ?></small>
    </div>
    <br>

    <button type="submit">Login</button>
</form>
