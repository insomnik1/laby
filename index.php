<?php require_once("./partials/grid.php") ?>

<?php require_once("./partials/move.php") ?>

<?php require_once("./partials/reset.php") ?>



<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Labyby</title>
    <link rel="stylesheet" href="./assets/css/styles.css">
</head>



<body>


    <?php require_once("partials/header.php"); ?>

    <main>


        <section id="game">
            <div id="laby">

                <?php generateGrid($_SESSION['grid'], $images, $_SESSION['player_pos'], $_SESSION['player_direction']); ?>

            </div>

            <form action="" method="post">

                <div id="nav">

                    <button class="up" type="submit" name="move" value="up">
                        <img src="./assets/images/up.png" alt="up">
                    </button>
                    <div class="side">
                        <button class="left" type="submit" name="move" value="left">
                            <img src="./assets/images/left.png" alt="left">

                        </button>

                        <button class="right" type="submit" name="move" value="right">
                            <img src="./assets/images/right.png" alt="right">

                        </button>
                    </div>
                    <button class="down" type="submit" name="move" value="down">
                        <img src="./assets/images/down.png" alt="down">
                </div>

                </button>
                <div id="reload">
                    <button class="reset" type="submit" name="reset">
                        <img src="./assets/images/reload.png" alt="reset">

                    </button>
                </div>
            </form>

        </section>

        <section id="event">
            <h2>Bouffe le fantome !!!!</h2>
            <div class="msg">
                <?php if ($message) : ?>
                    <p><strong><?= htmlspecialchars($message); ?></strong></p>
                <?php endif; ?>
            </div>
            <div class="win">
                <?php if ($winning) : ?>
                    <p><strong><?= htmlspecialchars($winning); ?></strong></p>
                    <img src="./assets/images/pacwin.gif" alt="pacman">
                <?php endif; ?>
            </div>
        </section>



    </main>


</body>

</html>