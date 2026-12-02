<?php
require'header.php';
?>
<main>
    <h1>Règles du jeu</h1>
    <p>Le jeu est basé sur le principe du pendu. Voici les règles :</p>
    <h3>Pour commencer la partie</h3>
    <ul>
        <li>Chaque joueur doit s'inscrire pour participer.</li>
        <li>Le but du jeu est de collecter le plus de points possible.</li>
        <li>Pour gagner des points, vous devrez reussir des parties, cependant si vous perdez, vous perdrez des points.</li>
    </ul>
    <h3>Le déroulement d'une partie</h3>
    <ul>
        <li>Une partie commence par le choix de la difficulté.</li>
        <li>Ensuite un mot incomplet vous est donne(plus la difficulter est simple plus le mot est complet).</li>
        <li>Vous devez ensuite deviner le mot en remplissant les lettres manquantes.</li>
        <li>Si vous donnez une bonne lettre toute les lettres correspondantes seront remplies, si vous donnez une mauvaise lettre vous perdrez une vie.</li>
        <li>Vous pouvez aussi donnez un mot complet, si vous avez gagné, si vous avez tort vous perdez deux vies.</li>
        <li>Vous avez un seulement 6 vies, si vous perdez toutes vos vies, la partie est terminée et vous avez perdu.</li>
    </ul>
    <h3>Le score</h3>
    <ul>
        <li>Le score est calculé en fonction de la difficulté choisie.</li>
        <li>Plus la difficulté est élevée, plus vous gagnez de points.</li>
        <li>Plus il vous reste de vies plus vous gagnez de points, si vous avez toutes vos vies vous gagnez le maximum de points.</li>
        <li>Vous pouvez consulter votre score et votre classement dans la section "Classement" (il faut être connecté).</li>
        <li>Le score en cas de defaite est calculé en fonction de la difficulté et de la taille du mot.</li>
        <li>Le score en cas de defaite est toujours négatif, vous perdez donc des points.</li>
        <li>Le score en cas de victoire est calculé en fonction de la difficulté, de la taille du mot et du nombre de vies restantes.</li>
        <li>Le score en cas de victoire est toujours positif, vous gagnez donc des points.</li>
        <li>Vous gagne aussi un bonus en plus si vous finissez le mot en le devinant en entier.</li>
    </ul>
    <p>Amusez-vous bien et bonne chance !</p>
<?php
require'footer.php';
?>