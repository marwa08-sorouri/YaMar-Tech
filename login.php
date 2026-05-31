<?php

include 'includes/header.php';
include 'includes/database.php';


$message = '';

if(isset($_POST['login'])){

    $_SESSION['nom'] = $_POST['nom'];

    $_SESSION['email'] = $_POST['email'];

    header("Location: profil.php");
    exit();

}

?>

<main>

<section class="form-section">

    <div class="form-container">

        <h2>Connexion</h2>

        <form method="POST">

            <div class="form-group">

                <input
                    type="text"
                    name="nom"
                    placeholder="Nom"
                    required
                >

            </div>

            <div class="form-group">

                <input
                    type="email"
                    name="email"
                    placeholder="Email"
                    required
                >

            </div>

            <button
                type="submit"
                name="login"
                class="form-btn"
            >
                Se connecter
            </button>

        </form>

        <p style="margin-top:20px;color:white;">
            <?php echo $message; ?>
        </p>

    </div>

</section>

</main>

<?php include 'includes/footer.php'; ?>