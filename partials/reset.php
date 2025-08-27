<?php

if (isset($_POST["reset"])) {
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
    session_destroy();
}

?>