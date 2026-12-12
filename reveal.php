<?php
require 'minesweeper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$cell = $_POST['cell'] ?? null;

if (!isValidCell($cell)) {
    flash('Dat vakje bestaat niet.');
    redirect('index.php');
}

reveal($cell);

redirect('index.php');
