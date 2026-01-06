<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT password FROM students WHERE student_id=?");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($hashed);
        $stmt->fetch();

        if (password_verify($password, $hashed)) {
            $_SESSION['logged_in'] = true;
            header("Location: dashboard.php");
        }
    }
}
?>

<form method="post">
    Student ID: <input type="text" name="student_id"><br>
    Password: <input type="password" name="password"><br>
    <button name="login">Login</button>
</form>
