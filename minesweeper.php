<?php

/*
 * De logica van het spel. Elke pagina haalt dit bestand binnen met require.
 *
 * Alles wat het spel moet onthouden, zit in $_SESSION['game']:
 * - mines: de vakjes met een mijn, bijvoorbeeld ['E3', 'F7']
 * - revealed: de omgedraaide vakjes met het aantal mijnen rondom, bijvoorbeeld ['A1' => 0, 'B2' => 3]
 * - flagged: de vakjes met een vlag, bijvoorbeeld ['C4' => true]
 * - status: playing, won of lost
 */

const ROWS = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
const COLUMNS = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
const NUMBER_OF_MINES = 10;

session_start();

if (!isset($_SESSION['game'])) {
    newGame();
}

function newGame(): void
{
    $_SESSION['game'] = [
        'mines' => placeMines(NUMBER_OF_MINES),
        'revealed' => [],
        'flagged' => [],
        'status' => 'playing',
    ];
}

/** Alle vakjes van het veld: A1, A2, ... J10. */
function allCells(): array
{
    $cells = [];
    foreach (ROWS as $row) {
        foreach (COLUMNS as $column) {
            $cells[] = $row . $column;
        }
    }

    return $cells;
}

function placeMines(int $count): array
{
    $cells = allCells();
    shuffle($cells);

    return array_slice($cells, 0, $count);
}

/** Bestaat dit vakje op het veld? Alles wat uit een formulier komt, controleer je. */
function isValidCell(mixed $cell): bool
{
    return is_string($cell) && in_array($cell, allCells(), true);
}

function isMine(string $cell): bool
{
    return in_array($cell, $_SESSION['game']['mines'], true);
}

/** De acht vakjes rond een vakje, ook diagonaal. Aan de rand zijn het er minder. */
function neighbours(string $cell): array
{
    $rowIndex = array_search($cell[0], ROWS, true);
    $column = (int) substr($cell, 1);
    $neighbours = [];

    foreach ([-1, 0, 1] as $rowOffset) {
        foreach ([-1, 0, 1] as $columnOffset) {
            if ($rowOffset === 0 && $columnOffset === 0) {
                continue;
            }

            $row = ROWS[$rowIndex + $rowOffset] ?? null;
            $neighbourColumn = $column + $columnOffset;

            if ($row !== null && in_array($neighbourColumn, COLUMNS, true)) {
                $neighbours[] = $row . $neighbourColumn;
            }
        }
    }

    return $neighbours;
}

function minesAround(string $cell): int
{
    return count(array_filter(neighbours($cell), 'isMine'));
}

function reveal(string $cell): void
{
    $game = &$_SESSION['game'];

    if ($game['status'] !== 'playing' || isset($game['flagged'][$cell])) {
        return;
    }

    if (isMine($cell)) {
        $game['status'] = 'lost';

        return;
    }

    $game['revealed'][$cell] = minesAround($cell);

    if (count($game['revealed']) === count(allCells()) - count($game['mines'])) {
        $game['status'] = 'won';
    }
}

/** Een vlag zetten, of weer weghalen. Een omgedraaid vakje krijgt geen vlag. */
function toggleFlag(string $cell): void
{
    $game = &$_SESSION['game'];

    if ($game['status'] !== 'playing' || isset($game['revealed'][$cell])) {
        return;
    }

    if (isset($game['flagged'][$cell])) {
        unset($game['flagged'][$cell]);
    } else {
        $game['flagged'][$cell] = true;
    }
}

/** Een melding voor de volgende pagina, die één keer getoond wordt. */
function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function pull(string $key, mixed $default = null): mixed
{
    $value = $_SESSION[$key] ?? $default;
    unset($_SESSION[$key]);

    return $value;
}

function redirect(string $location): never
{
    header('Location: ' . $location);
    exit;
}
