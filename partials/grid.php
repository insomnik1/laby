<?php


session_start();

$images = [
    'p' => './assets/images/pacman.png',
    'b' => './assets/images/barriere.png',
    'f' => './assets/images/fantome.gif',
    'o' => './assets/images/blanc.png',
    'm' => './assets/images/paceat.gif',
    'z' => './assets/images/brouillard.gif'

];


$grid = [
    ["p", "o", "o", "b", "o", "o", "o", "f"],
    ["o", "o", "b", "o", "o", "b", "b", "b"],
    ["b", "o", "b", "b", "o", "o", "o", "o"],
    ["o", "o", "o", "b", "b", "b", "b", "o"],
    ["o", "b", "b", "o", "o", "o", "b", "o"],
    ["o", "b", "o", "o", "b", "o", "b", "o"],
    ["o", "o", "b", "o", "b", "o", "o", "o"],
    ["b", "o", "o", "o", "o", "b", "b", "b"]
];
if (!isset($_SESSION["grid"])) {

    $_SESSION["grid"] = $grid;

    for ($y = 0; $y < count($grid); $y++) {
        for ($x = 0; $x < count($grid[$y]); $x++) {
            if ($grid[$y][$x] === 'p') {
                $_SESSION['player_pos'] = ['x' => $x, 'y' => $y];
                break 2;
            }
        }
    }
    $_SESSION['player_direction'] = 'right';
} else {
    $grid = $_SESSION["grid"];
}

function generateGrid($grid, $images, $player_pos, $player_direction)
{
    echo "<div class='grid-container'>";
    $rows = count($grid);
    $cols = count($grid[0]);
    $playerX = $player_pos['x'];
    $playerY = $player_pos['y'];

    for ($y = 0; $y < $rows; $y++) {
        echo "<div class='row'>";
        for ($x = 0; $x < $cols; $x++) {
            $distanceX = abs($x - $playerX);
            $distanceY = abs($y - $playerY);

            $visible = ($distanceX + $distanceY <= 1);

            $cellData = $visible ? $grid[$y][$x] : 'z';
            $imagePath = isset($images[$cellData]) ? $images[$cellData] : '';

            $directionClass = ($cellData === 'p') ? " direction-{$player_direction}" : "";


            echo "<div class='cell{$directionClass}'>";
            if ($imagePath) {
                echo "<img src='{$imagePath}' alt='{$cellData}'>";
            }
            echo "</div>";
        }
        echo "</div>";
    }
    echo "</div>";
}
