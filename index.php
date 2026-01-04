<!-- index.php -->
<?php
session_start();
if (isset($_POST['name']) && !empty(trim($_POST['name']))) {
    $_SESSION['player_name'] = htmlspecialchars($_POST['name']);
    header('Location: lobby.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Tic-Tac-Toe Multiplayer</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="centered">
    <h1>Welcome to Tic-Tac-Toe Online!</h1>
    <form method="post">
        <input type="text" name="name" placeholder="Enter your name" required>
        <button type="submit">Start</button>
    </form>
</div>
</body>
</html>
