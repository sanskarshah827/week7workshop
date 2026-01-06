<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
}

$theme = $_COOKIE['theme'] ?? 'light';
?>

<body style="background-color: <?= $theme == 'dark' ? 'black' : 'white' ?>;
color: <?= $theme == 'dark' ? 'white' : 'black' ?>">

<h2>Welcome to Dashboard</h2>
<a href="preference.php">Change Theme</a><br><br>

<form method="post" action="logout.php">
    <button>Logout</button>
</form>

</body>
s