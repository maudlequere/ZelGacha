<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZelGacha - <?= $_GET['page'] ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav class="header_nav">
            <img src="assets/img/logo.png" alt="logo ZelGacha" class="nav_logo">
            <a href="?page=accueil" class="nav_a">
                <img src="https://cdn-icons-png.flaticon.com/128/25/25694.png" class="nav_img" alt="Accueil"> 
                <br> Accueil 
            </a>
            <a href="?page=booster" class="nav_a">
                <img src="https://cdn-icons-png.flaticon.com/128/824/824393.png" class="nav_img" alt="Ouverture de boosters"> 
                <br> Booster 
            </a>
            <a href="?page=collection" class="nav_a">
                <img src="https://cdn-icons-png.flaticon.com/128/2280/2280294.png" class="nav_img" alt="Collection de cartes"> 
                <br> Collection 
            </a>
            <a href="?page=wiki" class="nav_a">
                <img src="https://cdn-icons-png.flaticon.com/128/8616/8616159.png" class="nav_img" alt="Différentes cartes disponibles"> 
                <br> Wiki 
            </a>
            <?php 
                if (isset($_SESSION['user_id']) && $_SESSION['user_role']=="USER"){
                    echo "<a href=\"?page=deconnexion\" class=\"nav_a\" onclick=\"return confirm('Voulez-vous vous déconnecter ?')\">";
                    echo "<img src=\"https://cdn-icons-png.flaticon.com/128/17/17004.png\" class=\"nav_img\" alt=\"Compte personnel\">";
                    echo "<br> Se déconnecter de ".$_SESSION['user_username'];
                    echo "</a>";
                }
                else if (isset($_SESSION['user_id'])&& $_SESSION['user_role']=="ADMIN"){
                    echo "<a href=\"?page=admin\" class=\"nav_a\">";
                    echo "<img src=\"https://cdn-icons-png.flaticon.com/128/4747/4747400.png\" class=\"nav_img\" alt=\"Compte personnel\">";
                    echo "<br> Admin ";
                    echo "</a>";

                    echo "<a href=\"?page=deconnexion\" class=\"nav_a\" onclick=\"return confirm('Voulez-vous vous déconnecter du compte ".$_SESSION['user_username']."?')\"";
                    echo "<img src=\"https://cdn-icons-png.flaticon.com/128/3934/3934107.png\" class=\"nav_img\" alt=\"Compte personnel\">";
                    echo "<br> Se déconnecter de ".$_SESSION['user_username'];
                    echo "</a>";
                }
                else {
                    echo "<a href=\"?page=connexion\" class=\"nav_a\">";
                    echo "<img src=\"https://cdn-icons-png.flaticon.com/128/17/17004.png\" class=\"nav_img\" alt=\"Compte personnel\">";
                    echo "<br> Se connecter / Créer compte";
                    echo "</a>";
                }
            ?>

        </nav>
    </header>
    <main>
        <?= $content ?? "" ?>
    </main>
    <footer>
        <p class="footer_copyright">@Copyright 2026</p>
    </footer> 
</body>
</html>
