<?php
require_once 'config.php';

if (!isset($_SESSION['username'])) {
    header('Location: connexion.php');
    exit;
}

$message = '';
$gameMessage = '';

if (isset($_POST['reset'])) {
    unset($_SESSION['mot'], $_SESSION['lettresTrouvees'], $_SESSION['erreurs'], $_SESSION['motEntierTrouve']);
    $difficultyQuery = isset($_SESSION['difficulty'])
        ? '?difficulty=' . rawurlencode($_SESSION['difficulty'])
        : '';
    header('Location: jeux.php' . $difficultyQuery);
    exit();
}

$requestedDifficulty = $_GET['difficulty'] ?? null;
if ($requestedDifficulty !== null && $requestedDifficulty !== ($_SESSION['difficulty'] ?? null)) {
    unset($_SESSION['mot'], $_SESSION['lettresTrouvees'], $_SESSION['erreurs'], $_SESSION['motEntierTrouve']);
}

if (!isset($_SESSION['mot'])) {
    $sql = 'SELECT words.word, words.difficulty, difficulty.nb_lettre
            FROM words
            INNER JOIN difficulty ON words.difficulty = difficulty.name';
    $params = [];

    if ($requestedDifficulty !== null) {
        $sql .= ' WHERE words.difficulty = :difficulty';
        $params['difficulty'] = $requestedDifficulty;
    }

    $sql .= ' ORDER BY RAND() LIMIT 1';
    $wordQuery = $dbh->prepare($sql);
    $wordQuery->execute($params);
    $selectedWord = $wordQuery->fetch(PDO::FETCH_ASSOC);

    if ($selectedWord === false) {
        $message = 'Aucun mot disponible pour cette difficulté.';
    } else {
        $_SESSION['mot'] = strtoupper($selectedWord['word']);
        $letters = array_unique(str_split($_SESSION['mot']));
        shuffle($letters);
        $_SESSION['lettresTrouvees'] = array_slice($letters, 0, (int) $selectedWord['nb_lettre']);
        $_SESSION['erreurs'] = 0;
        $_SESSION['motEntierTrouve'] = false;
        $_SESSION['difficulty'] = $selectedWord['difficulty'];
    }
}

if (isset($_SESSION['mot'])) {
    $mot = $_SESSION['mot'];

    if (!isset($_SESSION['motEntierTrouve'])) {
        $_SESSION['motEntierTrouve'] = false;
    }

    if ($_SESSION['erreurs'] < 7 && !$_SESSION['motEntierTrouve']) {
        if (isset($_POST['lettre'])) {
            $lettre = strtoupper($_POST['lettre']);

            if (!in_array($lettre, $_SESSION['lettresTrouvees'])) {
                $_SESSION['lettresTrouvees'][] = $lettre;

                if (strpos($mot, $lettre) === false) {
                    $_SESSION['erreurs']++;
                }
            }
        }

        if (isset($_POST['mot_complet'])) {
            $proposition = strtoupper(trim($_POST['mot_complet']));

            if ($proposition == $mot) {
                $_SESSION['lettresTrouvees'] = str_split($mot);
                $_SESSION['motEntierTrouve'] = true;
            } else {
                $_SESSION['erreurs'] += 2;
                if ($_SESSION['erreurs'] > 7) {
                    $_SESSION['erreurs'] = 7;
                }
                $gameMessage = 'Mauvais mot : tu perds 2 vies.';
            }
        }
    }

    $affichage = "";

    for ($i = 0; $i < strlen($mot); $i++) {
        if (in_array($mot[$i], $_SESSION['lettresTrouvees'])) {
            $affichage .= $mot[$i] . " ";
        } else {
            $affichage .= "_ ";
        }
    }

    $victoire = true;

    for ($i = 0; $i < strlen($mot); $i++) {
        if (!in_array($mot[$i], $_SESSION['lettresTrouvees'])) {
            $victoire = false;
            break;
        }
    }
}

require 'header.php';
?>
<main class="game">
    <div class="game-container">
        <div class="droite">
            <h1>Jeu du pendu</h1>
            <?php
            if ($message !== '') {
                echo '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
                echo '<p><a href="index.php">Choisir une difficulté</a></p>';
            } else {
            ?>
            <p class="word">Mot : <span><?php echo $affichage; ?></span></p>
            <p class="errors">Erreurs : <?php echo $_SESSION['erreurs']; ?>/7</p>
            <p>Lettres déjà testées : <?php echo implode(", ", $_SESSION['lettresTrouvees']); ?></p>
            <?php if (!$victoire && $_SESSION['erreurs'] < 7) { ?>
                <?php if ($gameMessage !== '') { ?>
                    <p><?php echo htmlspecialchars($gameMessage, ENT_QUOTES, 'UTF-8'); ?></p>
                <?php } ?>
                <form class="game-form" method="POST">
                    <label for="lettre">Choisis une lettre :</label>
                    <input type="text" id="lettre" name="lettre" maxlength="1" required>
                    <button type="submit">Tester</button>
                </form>
                <form class="game-form" method="POST">
                    <label for="mot_complet">Proposer le mot entier (+5 points si correct) :</label>
                    <input type="text" id="mot_complet" name="mot_complet" maxlength="30" required>
                    <button type="submit">Valider le mot</button>
                </form>
            <?php } ?>

            <form class="game-form" method="POST">
                <button type="submit" name="reset">Réessayer</button>
            </form>
        </div>
        <div class="gauche">
            <img class="pendu-image" src="img/<?php echo $_SESSION['erreurs']+1; ?>.png" alt="Pendu">
        </div>
    </div>
        <?php
        $score = $dbh->prepare("SELECT multiplicateur FROM difficulty WHERE name = :difficulty");
        $score->execute(['difficulty' => $_SESSION['difficulty']]);
        $multiplicateur = $score->fetchColumn();

        if ($victoire) {
            echo "<h2>Bravo ! Vous avez gagné !</h2>";

            $pointsGagnes = $multiplicateur * ((7 - $_SESSION['erreurs']) + strlen($mot));
            if ($_SESSION['motEntierTrouve']) {
                $pointsGagnes += 5;
            }

            $score = $dbh->prepare("INSERT INTO games (word, difficulty, attempts, victory, points, created_at, username) VALUES (:word, :difficulty, :attempt, true, :points, now(), :username)");
            $score->execute([
                'username' => $_SESSION['username'],
                'word' => $_SESSION['mot'],
                'difficulty' => $_SESSION['difficulty'],
                'attempt' => $_SESSION['erreurs'],
                'points' => $pointsGagnes,
            ]);

            $classement = $dbh->prepare("UPDATE users SET score = score + :points WHERE username = :username");
            $classement->execute([
                'username' => $_SESSION['username'],
                'points' => $pointsGagnes,
            ]);
        }

        if ($_SESSION['erreurs'] >= 7) {
            echo "<h2> perdu !</h2>";
            echo "<p>Le mot c'était : " . htmlspecialchars($mot, ENT_QUOTES, 'UTF-8') . "</p>";

            $pointsPerdus = $multiplicateur * strlen($mot);

            $score = $dbh->prepare("INSERT INTO games (word, difficulty, attempts, victory, points, created_at, username) VALUES (:word, :difficulty, :attempt,  false, :points, now(), :username)");
            $score->execute([
                'username' => $_SESSION['username'],
                'word' => $_SESSION['mot'],
                'difficulty' => $_SESSION['difficulty'],
                'attempt' => $_SESSION['erreurs'],
                'points' => -1 * $pointsPerdus,
            ]);

            $classement = $dbh->prepare("UPDATE users SET score = score + :points WHERE username = :username");
            $classement->execute([
                'username' => $_SESSION['username'],
                'points' => -1 * $pointsPerdus,
            ]);
        }
    }
    ?>
</main>
<?php
require 'footer.php';
?>
