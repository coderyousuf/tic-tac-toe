<?php
session_start();
if (!isset($_SESSION['player_name'])) {
    header('Location: index.php');
    exit;
}

$gamesFile = __DIR__ . '/storage/games.json';
if (!file_exists($gamesFile)) file_put_contents($gamesFile, json_encode([]));
$games = json_decode(file_get_contents($gamesFile), true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Lobby - Tic-Tac-Toe</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="centered">
    <h2>Hello, <?php echo $_SESSION['player_name']; ?>!</h2>
    <button onclick="createSession()">Create New Game</button>
    <h3>Available Games:</h3>
    <ul id="games-list">
        <?php foreach ($games as $id => $game): ?>
            <?php if (!$game['player2']): ?>
                <li>
                    <?php echo htmlspecialchars($game['player1']); ?>'s Game
                    <button onclick="joinSession('<?php echo $id; ?>')">Join</button>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>
</div>
<script>
function createSession() {
    fetch('api/create_session.php', {method: 'POST'})
        .then(res => res.json())
        .then(data => {
            if(data.success) window.location.href = 'game.php?game_id=' + data.game_id;
        });
}

function joinSession(gameId) {
    fetch('api/join_session.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'game_id=' + gameId
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) window.location.href = 'game.php?game_id=' + data.game_id;
    });
}
</script>
</body>
</html>
