<?php
session_start();
header('Content-Type: application/json');

$gameId = $_POST['game_id'] ?? null;
$pos = $_POST['position'] ?? null;
if ($gameId === null || $pos === null) exit;

$gamesFile = __DIR__ . '/../storage/games.json';
$games = json_decode(file_get_contents($gamesFile), true);

$game = $games[$gameId] ?? null;
if(!$game || $game['winner']) exit;

$player = $_SESSION['player_name'];
$symbol = $game['player1']==$player?'X':($game['player2']==$player?'O':null);
if(!$symbol || $game['turn'] !== $symbol || $game['board'][$pos]!==null) exit;

$game['board'][$pos] = $symbol;
$game['turn'] = $symbol==='X'?'O':'X';

function checkWinner($board){
    $wins=[[0,1,2],[3,4,5],[6,7,8],[0,3,6],[1,4,7],[2,5,8],[0,4,8],[2,4,6]];
    foreach($wins as $w){
        if($board[$w[0]] && $board[$w[0]]==$board[$w[1]] && $board[$w[1]]==$board[$w[2]]) return $board[$w[0]];
    }
    return in_array(null,$board)?null:'Draw';
}

$game['winner'] = checkWinner($game['board']);
$games[$gameId] = $game;
file_put_contents($gamesFile, json_encode($games));
