<?php
require'header.php';
?>
<main>
    <table>
        <thead>
            <th>Joueur</th>
            <th>Classement</th>
            <th>Score</th>
        </thead>
        <tbody>
            <?php
            $classement = $dbh->prepare("SELECT username, score FROM users ORDER BY score desc ");
            $classement->execute([]);
            $joueurs = $classement -> fetchAll(PDO::FETCH_ASSOC);
            foreach ($joueurs as $rank => $joueur){
                if (isset($_SESSION['username'])) {
                    if ($joueur['username'] == $_SESSION['username' ]){
                        ?>
                        <tr>
                            <td class ="player"><?php echo htmlspecialchars($joueur['username']); ?></td>
                            <td class ="player"><?php echo htmlspecialchars($rank + 1); ?></td>
                            <td class ="player"><?php echo htmlspecialchars($joueur['score']); ?></td>
                        </tr>
                        <?php
                    }
                }
                elseif ($rank % 2 == 0){
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($joueur['username']); ?></td>
                        <td><?php echo htmlspecialchars($rank + 1); ?></td>
                        <td><?php echo htmlspecialchars($joueur['score']); ?></td>
                    </tr>
                <?php
                }
                else{
                    ?>
                    <tr>
                        <td class = "gris"><?php echo htmlspecialchars($joueur['username']); ?></td>
                        <td class = "gris"><?php echo htmlspecialchars($rank + 1); ?></td>
                        <td class = "gris"><?php echo htmlspecialchars($joueur['score']); ?></td>
                    </tr>
                <?php
                }
            }
            ?>
        </tbody>    
    </table>
</main>
<?php
require'footer.php';
?>