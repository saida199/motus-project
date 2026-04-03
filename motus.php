<?php
session_start();

require_once __DIR__ . '/classes/WordRepository.php';
require_once __DIR__ . '/classes/Game.php';

$repo = new WordRepository(__DIR__ . '/data/words.json');

// Initialisation du jeu
if (!isset($_SESSION['secret_word'])) {
    $_SESSION['secret_word'] = $repo->getRandomWord();
    $_SESSION['attempts'] = [];
}

$game = new Game($_SESSION['secret_word'], $_SESSION['attempts']);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guess'])) {
    $guess = trim($_POST['guess']);

    if ($guess === '') {
        $message = "Veuillez entrer un mot.";
    } else {
        $game->addAttempt($guess);
        $_SESSION['attempts'] = $game->getAttempts();

        if ($game->isWon()) {
            $message = "Bravo ! Vous avez trouvé le mot : " . $game->getSecretWord();

            // Enregistrement score
            require __DIR__ . '/config/db.php';
            $stmt = $pdo->prepare("INSERT INTO word (word) VALUES (:word)");
            $stmt->execute(['word' => $game->getSecretWord()]);
        } elseif ($game->isLost()) {
            $message = "Dommage ! Le mot était : " . $game->getSecretWord();
        }
    }
}

if (isset($_POST['reset'])) {
    session_destroy();
    header("Location: motus.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Motus</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h1>Motus</h1>

    <p>Première lettre : <strong><?= $game->getFirstLetter() ?></strong></p>

    <?php if ($message): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <div class="grid">
        <?php foreach ($game->getAttempts() as $attempt): ?>
            <div class="row">
                <?php foreach ($attempt['letters'] as $letter): ?>
                    <span class="cell <?= $letter['status'] ?>">
                        <?= $letter['char'] ?>
                    </span>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <?php
        $remaining = $game->getMaxAttempts() - count($game->getAttempts());
        $len = strlen($game->getSecretWord());
        for ($i = 0; $i < $remaining; $i++): ?>
            <div class="row">
                <?php for ($j = 0; $j < $len; $j++): ?>
                    <span class="cell empty"></span>
                <?php endfor; ?>
            </div>
        <?php endfor; ?>
    </div>

    <?php if (!$game->isWon() && !$game->isLost()): ?>
        <form method="post" class="form">
            <input type="text" name="guess" maxlength="<?= strlen($game->getSecretWord()) ?>" autofocus>
            <button type="submit">Valider</button>
        </form>
    <?php endif; ?>

    <form method="post">
        <button type="submit" name="reset">Rejouer</button>
    </form>

    <a href="score.php">Voir le mur de la gloire</a>
</div>
</body>
</html>