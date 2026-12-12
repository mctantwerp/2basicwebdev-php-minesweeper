<?php
require 'minesweeper.php';

$game = $_SESSION['game'];
$message = pull('flash');

// Omdraaien of een vlag zetten. Dat bepaalt naar welk script het formulier gaat.
$mode = ($_GET['mode'] ?? 'reveal') === 'flag' ? 'flag' : 'reveal';
$action = $mode === 'flag' ? 'flag.php' : 'reveal.php';
$isPlaying = $game['status'] === 'playing';
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mijnenveger</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 40px; }
        table { border-collapse: collapse; }
        td { padding: 0; }
        td button, td span { display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; margin: 1px; border: 0; font: inherit; font-weight: bold; }
        td button { background: #999; cursor: pointer; }
        td button:hover { background: #777; }
        td button:disabled { cursor: default; }
        .clear { background: #cfe8cf; }
        .mine { background: #e55; }
        .flagged { background: #f90; }
        .mode a { margin-right: 12px; }
        .mode .active { font-weight: bold; color: inherit; text-decoration: none; }
        .message { padding: 8px 12px; background: #fde; }
    </style>
</head>
<body>
    <h1>Mijnenveger</h1>

    <?php if ($message): ?>
        <p class="message"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if ($game['status'] === 'lost'): ?>
        <p><strong>Boem. Game over.</strong></p>
    <?php elseif ($game['status'] === 'won'): ?>
        <p><strong>Gewonnen! Alle vakjes zonder mijn zijn omgedraaid.</strong></p>
    <?php else: ?>
        <p class="mode">
            <a href="index.php" class="<?= $mode === 'reveal' ? 'active' : '' ?>">Omdraaien</a>
            <a href="index.php?mode=flag" class="<?= $mode === 'flag' ? 'active' : '' ?>">Vlag zetten</a>
            <?= NUMBER_OF_MINES ?> mijnen, <?= count($game['flagged']) ?> vlaggen
        </p>
    <?php endif; ?>

    <form action="<?= $action ?>" method="post">
        <table>
            <?php foreach (ROWS as $row): ?>
                <tr>
                    <?php foreach (COLUMNS as $column): ?>
                        <?php $cell = $row . $column; ?>
                        <td>
                            <?php if (isset($game['revealed'][$cell])): ?>
                                <span class="clear"><?= $game['revealed'][$cell] ?: '' ?></span>
                            <?php elseif (!$isPlaying && isMine($cell)): ?>
                                <span class="mine">*</span>
                            <?php elseif (isset($game['flagged'][$cell])): ?>
                                <button class="flagged" name="cell" value="<?= $cell ?>" title="<?= $cell ?>" <?= $isPlaying ? '' : 'disabled' ?>>F</button>
                            <?php else: ?>
                                <button name="cell" value="<?= $cell ?>" title="<?= $cell ?>" <?= $isPlaying ? '' : 'disabled' ?>></button>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </table>
    </form>

    <form action="reset.php" method="post">
        <p><button>Nieuw spel</button></p>
    </form>
</body>
</html>
