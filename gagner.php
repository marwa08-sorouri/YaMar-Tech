<?php

include 'includes/header.php';

/* =========================
   INITIALISATION
========================= */

if(!isset($_SESSION['secret'])){

    $_SESSION['secret'] = rand(1,10);

}

if(!isset($_SESSION['tentatives'])){

    $_SESSION['tentatives'] = 0;

}

$message = '';

$coupon = '-30% (BEST30)';

/* =========================
   TRAITEMENT FORMULAIRE
========================= */

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $proposition = (int) $_POST['nombre'];

    $_SESSION['tentatives']++;

    $secret = $_SESSION['secret'];

    if($proposition == $secret){

        /* =========================
           REDUCTION SELON TENTATIVES
        ========================= */

        if($_SESSION['tentatives'] == 1){

            $coupon = '-50% (MASTER50)';

        }elseif($_SESSION['tentatives'] <= 3){

            $coupon = '-30% (BEST30)';

        }else{

            $coupon = '-10% (LUCK10)';

        }

        $message =
        'Bravo ! Vous avez trouvé le nombre secret.';

        /* =========================
           RESET JEU
        ========================= */

        $_SESSION['secret'] = rand(1,10);

        $_SESSION['tentatives'] = 0;

    }elseif($proposition < $secret){

        $message =
        'Le nombre secret est plus grand.';

    }else{

        $message =
        'Le nombre secret est plus petit.';

    }

}

?>

<main>

<section class="form-section">

    <div class="form-container">

        <h2>
            Gagnez un coupon de réduction !
        </h2>

        <p
            style="
            text-align:center;
            margin-bottom:25px;
            color:#6B7280;
            line-height:1.8;
            "
        >
            Devinez le nombre secret entre
            <strong>1 et 10</strong>.
            <br>
            Moins vous avez de tentatives,
            plus la réduction est grande !
        </p>

        <div
            style="
            margin-bottom:25px;
            text-align:center;
            "
        >

            <h3
                style="
                color:#111827;
                margin-bottom:10px;
                "
            >
                Tentatives :
                <?php echo $_SESSION['tentatives']; ?>
            </h3>

            <p
                style="
                color:#4F46E5;
                font-size:22px;
                font-weight:bold;
                "
            >
                Coupon actuel :
                <?php echo $coupon; ?>
            </p>

        </div>

        <form method="POST">

            <div class="form-group">

                <input
                    type="number"
                    name="nombre"
                    min="1"
                    max="10"
                    placeholder="Votre proposition (1 à 10)"
                    required
                >

            </div>

            <button
                type="submit"
                class="form-btn"
            >
                Vérifier
            </button>

        </form>

        <p
            style="
            margin-top:25px;
            text-align:center;
            color:#111827;
            font-weight:bold;
            "
        >
            <?php echo $message; ?>
        </p>

    </div>

</section>

</main>

<?php include 'includes/footer.php'; ?>