<?php
require'header.php';
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
} 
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
                
                if ($rank % 2 == 0){
                    if ($joueur['username'] == $_SESSION['username' ]){
                        ?>
                        <tr>
                            <td class ="player"><?php echo htmlspecialchars($joueur['username']); ?></td>
                            <td class ="player"><?php echo htmlspecialchars($rank + 1); ?></td>
                            <td class ="player"><?php echo htmlspecialchars($joueur['score']); ?></td>
                        </tr>
                        <?php
                    }
                    else{ 
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($joueur['username']); ?></td>
                        <td><?php echo htmlspecialchars($rank + 1); ?></td>
                        <td><?php echo htmlspecialchars($joueur['score']); ?></td>
                    </tr>
                    <?php
                    }
                }
                else{
                    if ($joueur['username'] == $_SESSION['username' ]){
                    ?>
                        <tr>
                            <td class ="player"><?php echo htmlspecialchars($joueur['username']); ?></td>
                            <td class ="player"><?php echo htmlspecialchars($rank + 1); ?></td>
                            <td class ="player"><?php echo htmlspecialchars($joueur['score']); ?></td>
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
            }
            ?>
        </tbody>    
    </table>
</main>
<?php
require'footer.php';
?>