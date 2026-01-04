<?php
session_start();
header('Content-Type: application/json');
$gameId = $_GET['game_id'] ?? null;
$gamesFile = __DIR__ . '/../storage/games.json';
$games = json_decode(file_get_contents($gamesFile), true);

if (!$gameId || !isset($games[$gameId])) exit(json_encode(['error'=>'Invalid game']));
echo json_encode($games[$gameId]);
