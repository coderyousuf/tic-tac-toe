<?php
session_start();
if (!isset($_SESSION['player_name']) || !isset($_GET['game_id'])) {
    header('Location: index.php'); exit;
}
$gameId = $_GET['game_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Tic-Tac-Toe</title>
<link rel="stylesheet" href="assets/style.css">
<style>
#board { display:grid; grid-template-columns: repeat(3,100px); gap:5px; margin-top:20px; }
.cell { width:100px; height:100px; display:flex; justify-content:center; align-items:center; font-size:48px; background:#fff; color:#000; cursor:pointer; }
.cell.disabled { background:#ddd; cursor:not-allowed; }
</style>
</head>
<body>
<div class="centered">
    <h2>Tic-Tac-Toe Online</h2>
    <div id="status">Waiting for opponent...</div>
    <div id="board"></div>
</div>
<script>
const gameId = '<?php echo $gameId; ?>';
let playerSymbol = '';
let boardData = Array(9).fill(null);

function renderBoard() {
    const board = document.getElementById('board');
    board.innerHTML = '';
    boardData.forEach((cell, i) => {
        const div = document.createElement('div');
        div.className = 'cell' + (cell || boardData.turn !== playerSymbol ? '' : '');
        div.innerText = cell ?? '';
        div.onclick = () => makeMove(i);
        board.appendChild(div);
    });
}

function updateGame() {
    fetch('api/get_game_state.php?game_id=' + gameId)
        .then(res => res.json())
        .then(data => {
            if(!playerSymbol && data.player1 === '<?php echo $_SESSION['player_name']; ?>') playerSymbol='X';
            if(!playerSymbol && data.player2 === '<?php echo $_SESSION['player_name']; ?>') playerSymbol='O';
            boardData = data.board;
            document.getElementById('status').innerText = data.winner ? (data.winner==='Draw'?'Draw!':'Winner: '+data.winner) : 'Turn: ' + data.turn;
            renderBoard();
        });
}
setInterval(updateGame, 1000);

function makeMove(pos) {
    fetch('api/move.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body: 'game_id='+gameId+'&position='+pos
    });
}
</script>
</body>
</html>
