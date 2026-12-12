<?php
require 'minesweeper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php?mode=flag');
}

$cell = $_POST['cell'] ?? null;

if (!isValidCell($cell)) {
    flash('Dat vakje bestaat niet.');
    redirect('index.php?mode=flag');
}

toggleFlag($cell);

redirect('index.php?mode=flag');
