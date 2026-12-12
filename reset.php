<?php
require 'minesweeper.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    newGame();
}

redirect('index.php');
