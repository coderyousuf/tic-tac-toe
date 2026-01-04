<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['player_name'])) exit(json_encode(['success'=>false]));

$gameId = $_POST['game_id'] ?? null;
if (!$gameId) exit(json_encode(['success'=>false]));

$gamesFile = __DIR__ . '/../storage/games.json';
$games = json_decode(file_get_contents($gamesFile), true);

if (!isset($games[$gameId]) || $games[$gameId]['player2']) {
    exit(json_encode(['success'=>false]));
}

$games[$gameId]['player2'] = $_SESSION['player_name'];
file_put_contents($gamesFile, json_encode($games));
echo json_encode(['success'=>true, 'game_id'=>$gameId]);
