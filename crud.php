<?php
require_once "config.php";

if (isset($_POST['add'])) {
    header("Location:add_student.php"); 
    exit();
} 

elseif (isset($_POST['create'])) {
    header("Location:create_result.php");
    exit();

} elseif (isset($_POST['update'])) {
    header("Location:update_result.php");
    exit();

} elseif (isset($_POST['delete'])) {
    header("Location:delete_result.php");
    exit();
}
mysqli_close($link);
?>
