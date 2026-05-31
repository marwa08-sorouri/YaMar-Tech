<?php

include 'includes/functions.php';
include 'includes/header.php';
include 'includes/database.php';

/* =========================
   HORAIRES DU JOUR
========================= */

$jourSemaine = date('N');

switch($jourSemaine){

    case 1:
    case 2:
    case 3:
    case 4:
    case 5:
        $statut = "Ouvert";
        $horaires = "09h00 - 13h00 | 15h00 - 19h00";
        break;

    case 6:
        $statut = "Ouvert";
        $horaires = "09h00 - 13h00";
        break;

    default:
        $statut = "Fermé";
        $horaires = "Fermé";
}

/* =========================
   FORMULAIRE
========================= */

$messageResult = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    $nomPattern = "/^[a-zA-ZÀ-ÿ\s-]{2,30}$/";
    $telephonePattern = "/^[0-9]{10}$/";

    $emailValid = filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    );

    if(

        preg_match($nomPattern, $nom) &&
        preg_match($nomPattern, $prenom) &&
        preg_match($telephonePattern, $telephone) &&
        $emailValid

    ){

        $data =
        "Nom : $nom | " .
        "Prenom : $prenom | " .
        "Telephone : $telephone | " .
        "Email : $email | " .
        "Message : $message"
        . PHP_EOL;

        $sql = "
        
        INSERT INTO messages(nom,telephone,prenom,email,message)
        VALUES('$prenom','$nom','$email','$telephone','$message')";
         mysqli_query($conn,$sql);

        $messageResult =
        "Message envoyé avec succès.";

    }else{

        $messageResult =
        "Veuillez entrer des informations valides.";

    }

}

?>

<main>

<!-- =========================
     FORMULAIRE
========================= -->

<section class="form-section">

    <div class="form-container">

        <h2>
            Contactez YaMar Tech
        </h2>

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
                    type="text"
                    name="prenom"
                    placeholder="Prénom"
                    required
                >
            </div>

            <div class="form-group">
                <input
                    type="text"
                    name="telephone"
                    placeholder="Téléphone"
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

            <div class="form-group">
                <textarea
                    name="message"
                    placeholder="Votre message"
                    required
                ></textarea>
            </div>

            <button
                type="submit"
                class="form-btn"
            >
                Envoyer
            </button>

        </form>

        <?php if($messageResult != ''): ?>

            <p
                style="
                margin-top:20px;
                text-align:center;
                color:#111827;
                font-weight:bold;
                "
            >
                <?php echo $messageResult; ?>
            </p>

        <?php endif; ?>

    </div>

</section>

<!-- =========================
     INFORMATIONS MAGASIN
========================= -->

<div class="contact-wrapper">

    <div class="today-box">

        <h2>
            Aujourd'hui : <?php echo $statut; ?>
        </h2>

        <p>
            Horaires : <?php echo $horaires; ?>
        </p>

    </div>

    <div class="contact-grid">

        <!-- TABLEAU -->

        <div class="schedule-table">

            <h3>
                📅 Jours d'ouverture
            </h3>

            <table>

                <tr>
                    <th>Jour</th>
                    <th>Horaires</th>
                    <th>Statut</th>
                </tr>

                <tr>
                    <td>Lundi</td>
                    <td>09h-13h | 15h-19h</td>
                    <td><span class="status-open">Ouvert</span></td>
                </tr>

                <tr>
                    <td>Mardi</td>
                    <td>09h-13h | 15h-19h</td>
                    <td><span class="status-open">Ouvert</span></td>
                </tr>

                <tr>
                    <td>Mercredi</td>
                    <td>09h-13h | 15h-19h</td>
                    <td><span class="status-open">Ouvert</span></td>
                </tr>

                <tr>
                    <td>Jeudi</td>
                    <td>09h-13h | 15h-19h</td>
                    <td><span class="status-open">Ouvert</span></td>
                </tr>

                <tr>
                    <td>Vendredi</td>
                    <td>09h-13h | 15h-19h</td>
                    <td><span class="status-open">Ouvert</span></td>
                </tr>

                <tr>
                    <td>Samedi</td>
                    <td>09h-13h</td>
                    <td><span class="status-open">Ouvert</span></td>
                </tr>

                <tr>
                    <td>Dimanche</td>
                    <td>—</td>
                    <td><span class="status-close">Fermé</span></td>
                </tr>

            </table>

        </div>

        <!-- SIDEBAR -->

        <div class="sidebar">

            <div class="info-card">

                <h3>
                    📍 Nos coordonnées
                </h3>

                <p>Hay Tilila, Agadir</p>

                <p>05 28 23 45 67</p>

                <p>contact@yamartech.ma</p>

            </div>

            <div class="info-card">

                <h3>
                    🕒 Nos horaires
                </h3>

                <p><strong>Lundi - Vendredi</strong></p>
                <p>09h00 - 13h00</p>
                <p>15h00 - 19h00</p>

                <br>

                <p><strong>Samedi</strong></p>
                <p>09h00 - 13h00</p>

                <br>

                <p><strong>Dimanche</strong></p>
                <p>Fermé</p>

            </div>

        </div>

    </div>

</div>

</main>


<?php include 'includes/footer.php'; ?>