<?php

include 'includes/header.php';

if(isset($_POST['save'])){

    setcookie(
        'theme',
        $_POST['theme'],
        time() + (86400 * 30)
    );

    setcookie(
        'langue',
        $_POST['langue'],
        time() + (86400 * 30)
    );

    header("Location: profil.php");
    exit();

}

?>

<main>

<section class="form-section">

    <div class="form-container">

        <h2>Mon Profil</h2>

        <p>
            Nom :
            <?php
            echo $_SESSION['nom'] ?? 'Non connecté';
            ?>
        </p>

        <p>
            Email :
            <?php
            echo $_SESSION['email'] ?? 'Non connecté';
            ?>
        </p>
        <p class="profile-info">
             <strong>Nom :</strong>
             <?php echo $_SESSION['nom'] ?? 'Non connecté'; ?>
        </p>

        <p class="profile-info">
            <strong>Email :</strong>
            <?php echo $_SESSION['email'] ?? 'Non connecté'; ?>
        </p>

        <hr style="margin:20px 0;">

        <form method="POST">

            <div class="form-group">
                <label>Thème</label>
                <select name="theme">
                    <option value="dark"> Dark </option>

                    <option value="light"> Light </option>
                </select>
            </div>

            <div class="form-group">
                <label>Langue</label>
                <select name="langue">
                    <option value="Français"> Français </option>
                    <option value="English"> English </option>
                    <option value="العربية"> العربية </option>
                </select>
            </div>

            <button
                class="form-btn"
                name="save"
            >
                Enregistrer
            </button>

        </form>

        <hr style="margin:20px 0;">

        <p>
            Thème :
            <?php echo $_COOKIE['theme'] ?? 'Non défini'; ?>
        </p>

        <p>
            Langue :
            <?php echo $_COOKIE['langue'] ?? 'Non définie'; ?>
        </p>

    </div>

</section>

</main>

<?php include 'includes/footer.php'; ?>