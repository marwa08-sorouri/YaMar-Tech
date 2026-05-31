<?php

session_start();
$theme = $_COOKIE['theme'] ?? 'dark';

?>
<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>YaMar Tech</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body class="<?php echo $theme; ?>">

<header>

    <div class="container navbar">

        <div class="logo">
            YaMar <span>Tech</span>
        </div>

        <nav>

            <ul>

                <li>
                    <a href="index.php">
                        Accueil
                    </a>
                </li>

                <li>
                    <a href="menu.php">
                        Produits
                    </a>
                </li>

                <li>
                    <a href="panier.php">
                        Panier
                    </a>
                </li>

                <li>
                    <a href="gagner.php">
                        Gagner
                    </a>
                </li>

                <li>
                    <a href="contact.php">
                        Contact
                    </a>
                </li>

                <li>
                    <a href="newsletter.php">
                        Newsletter
                    </a>
                </li>
                <li>
                    <a href="login.php">
                        Connexion
                    </a>
                </li>
                
                <li>
                    <a href="profil.php">
                        Profil
                    </a>
                </li>

            </ul>

        </nav>

    </div>

</header>