<?php
require'header.php';
?>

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
            ?>
            <tr>
                <td><?php echo htmlspecialchars($joueur['username']); ?></td>
                <td><?php echo htmlspecialchars($rank + 1); ?></td>
                <td><?php echo htmlspecialchars($joueur['score']); ?></td>
            </tr>
            <?php
        }
        ?>
    </tbody>    
</table>

<?php
require'footer.php';
?>