<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['player_name'])) exit(json_encode(['success'=>false]));

$gamesFile = __DIR__ . '/../storage/games.json';
$games = json_decode(file_get_contents($gamesFile), true);

$gameId = uniqid();
$games[$gameId] = [
    'player1' => $_SESSION['player_name'],
    'player2' => null,
    'board' => array_fill(0,9,null),
    'turn' => 'X',
    'winner' => null
];

file_put_contents($gamesFile, json_encode($games));
echo json_encode(['success'=>true, 'game_id'=>$gameId]);
