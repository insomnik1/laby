<?php

session_start();

$message = "";
$winning = "";
$game_over = false;

if (isset($_POST["move"])) {
    $current_pos = $_SESSION['player_pos'];
    $new_pos = $current_pos;
    $move_direction = $_POST['move'];

    switch ($move_direction) {
        case 'up':
            $new_pos['y']--;
            break;
        case 'down':
            $new_pos['y']++;
            break;
        case 'left':
            $new_pos['x']--;
            break;
        case 'right':
            $new_pos['x']++;
            break;
    }

    $grid = $_SESSION['grid'];
    $rows = count($grid);
    $cols = count($grid[0]);

    if ($new_pos['y'] >= 0 && $new_pos['y'] < $rows  && $new_pos['x'] >= 0 && $new_pos['x'] < $cols) {
        $target_cell = $grid[$new_pos['y']][$new_pos['x']];
        if ($target_cell === 'o') {
            $grid[$current_pos['y']][$current_pos['x']] = 'o';
            $grid[$new_pos['y']][$new_pos['x']] = 'p';
            $_SESSION['player_pos'] = $new_pos;
            $_SESSION['grid'] = $grid;
            $_SESSION['player_direction'] = $move_direction;
        } elseif ($target_cell === 'b') {
            $message = "Vous ne pouvez pas bouffer une barrière !";
        } elseif ($target_cell === 'f') {
            $winning = "Félicitations, vous avez bouffé le fantome !";
            $grid[$current_pos['y']][$current_pos['x']] = 'o';
            $grid[$new_pos['y']][$new_pos['x']] = 'm';
            $_SESSION['player_pos'] = $new_pos;
            $_SESSION['grid'] = $grid;
            $game_over = true;
            $_SESSION['player_direction'] = $move_direction;
        }
    } else {
        $message = "Vous voulez tomber dans le vide ou quoi ???!!!";
    }
}
