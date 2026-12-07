<h1>projet transversale jeu du pendu</h1>
<h4>Dhia, Eliot, Antoine</h4>

<h2>1. Fonctionnalités principales</h2>

<h3>1.1. Gestion des utilisateurs</h3>
<h4>L’utilisateur peut s’inscrire avec : </h4>
- un email <br>
- un nom d'utilisateur unique <br>
- un mot de passe valide (1 majuscule, 1 minuscule, 1 caractère spéciale et au moins 12 caractère). <br>
<h4>Validation des données :</h4>
- Email conforme avec " input type="email" required " <br>
- Mot de passe valide selon la CNIL avec des verification succesive par exemple<br>
elseif (!preg_match('/\p{Nd}/u', $password)) {<br>
        $message = "Il faut au moins un chiffre.";}<br>
- nom d'utilisateur en 1 exemplaire dans la base de donnée<br>
<h4>Sessions :</h4>
- Lorsqu’un utilisateur est connecté, il ne peut plus accéder à /connexion.php ou /inscription.php<br>
il est redirigé automatiquement vers la page d'accueille /index.php.<br>
- Lorsqu’un utilisateur n’est pas connecté, il ne peut accéder à aucune page<br>
du jeu /classement.php /jeux.php: redirection automatique vers /connexion.php.<br>
<h4>Déconnexion :</h4>
Un bouton permet de fermer correctement la session utilisateur avec session_unset() et session_destoy() et redirige automatiquement vers /index.php<br>

<h3>1.2. Jeu du pendu</h3>
<h4>Depuis le menu principal, l’utilisateur peut :</h4>
- Commencer une nouvelle partie de la difficulté de son choix<br>
- Accéder a la page “Classement” si il est connecté<br>
- Accéder à la page “Règles du jeu”<br>
- Se connecter / s'inscrire / se deconnecter <br>
<h4>Choix du niveau</h4>
dans la page d'acceuil l'utilisateur si il est connecté peut choisir entre:<br>
- Facile<br>
- Moyen<br>
- Difficile<br>
Chaque niveau utilise une liste de mots différente, stockée en base de données.

<h3>1.3. Liste des mots et tirage</h3>
La base une table regroupant :<br>
- le mot<br>
- Sa difficulté (easy / medium / hard )<br>
Un mot est tiré aléatoirement selon la difficulté.<br>
Pour aider les joueurs, certaines lettre devront etre afficher dès la début de la partie suivant le niveau de difficulté :<br>
• easy : 2 lettres aléatoires révélées<br>
• medium : 1 lettre révélée<br>
• harde : aucune lettre révélée<br>
Lorsqu’une lettre révélée apparaît plusieurs fois, toutes ses occurrences sont affiché.<br>

<h3>1.4. Déroulement de la partie</h3>
À chaque tour, l’utilisateur peut :<br>
1. Proposer une lettre<br>
2. Proposer un mot entier<br>
<h4>Règles</h4>
- Lettre correcte :<br>
Toutes les occurrences sont révélées dans le mot.<br>
- Lettre incorrecte :<br>
Le joueur perd une vie.<br>
- Lettre déjà tentée auparavant :<br>
Ne fait pas perdre de vie.<br>
- Mot correct :<br>
Victoire immédiate + bonus.<br>
- Mot incorrect :<br>
Perte de 2 vies.<br>
L’interface affiche :<br>
- Le mot avec les lettres trouvées dans leur ordre exact<br>
- Les emplacements vides restants<br>
- Les lettres déjà testées<br>
- Le nombre de vies restantes<br>
- Le visuel du pendu<br>

<h3>1.5. Fin de partie & scoring</h3>
- victoire :<br>
  multiplicateur de difficulte * (vie restante + taille du mot)<br>
- defaite :<br>
  multiplicateur de difficulte * taille du mot<br>
À la fin de chaque partie :<br>
• Si le joueur gagne, il gagne des points<br>
• S’il perd, il perd des points (il peut etre dans le negatif)<br>
Les résultats sont enregistrés en base.<br>

<h3>1.6. Classement</h3>
- Affiche tout les joueurs en fonction du total de points dans un tableau.<br>
- Le classement est calculé dynamiquement.<br>

<h2>2. Technologies utilisées</h2>
Frontend<br>
- HTML5 / CSS3<br>
pour la structure et le style
Backend<br>
- PHP<br>
pour le lien avec la base de donnée (classement, jeux, connexion ...), la logique de jeu, la connexion / inscription / déconnexion

<h2>3. Base de données (MySQL)</h2>
Table users<br>
- id<br>
- username<br>
- email<br>
- password<br>
- created_at<br>
- score<br>
Table words<br>
- id<br>
- word<br>
- difficulty (easy / medium / hard)<br>
Table games<br>
- id<br>
- word_id<br>
- difficulty<br>
- attempts<br>
- victory (0/1)<br>
- points<br>
- created_at<br>
- username<br>
Table difficulty<br>
- id<br>
- name<br>
- color<br>
- nb_lettre<br>
- multiplicateur<br>
