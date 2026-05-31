<?php

include 'includes/functions.php';
include 'includes/header.php';

/* =========================
   INITIALISATION PANIER
========================= */

if(!isset($_SESSION['panier'])){

    $_SESSION['panier'] = [];

}

/* =========================
   AJOUT PRODUIT
========================= */

if(isset($_GET['add'])){

    $id = $_GET['add'];

    $_SESSION['panier'][] = $id;

}

/* =========================
   RECUPERATION PRODUITS
========================= */

$cartItems = [];

$total = 0;

foreach($_SESSION['panier'] as $id){

    $produit = getProduitById($id);

    if($produit){

        $cartItems[] = $produit;

        $total += $produit['prix'];

    }

}

/* =========================
   SUPPRESSION PRODUIT
========================= */

if(isset($_GET['remove'])){

    $index = $_GET['remove'];

    if(isset($_SESSION['panier'][$index])){

        unset($_SESSION['panier'][$index]);

        $_SESSION['panier'] =
        array_values($_SESSION['panier']);

    }

}

?>

<main>

<section class="products-section">

    <div class="container">

        <h2 class="section-title">
            Votre Panier
        </h2>

        <?php if(count($cartItems) > 0): ?>

            <div class="cart-grid">

                <?php foreach($cartItems as $index => $item): ?>

                    <div class="cart-card">

                        <img
                            src="assets/images/<?php echo e($item['image']); ?>"
                            alt="<?php echo e($item['nom']); ?>"
                        >

                        <div class="cart-info">

                            <h3>
                                <?php echo e($item['nom']); ?>
                            </h3>

                            <p>
                                <?php echo e($item['description']); ?>
                            </p>

                            <div class="cart-price">
                                <?php echo e($item['prix']); ?> DH
                            </div>

                            <a
                                href="panier.php?remove=<?php echo $index; ?>"
                                class="remove-btn"
                            >
                                Supprimer
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <div
                style="
                margin-top:40px;
                text-align:center;
                "
            >

                <h2
                    style="
                    color:#111827;
                    "
                >
                    Total :
                    <?php echo $total; ?> DH
                </h2>

            </div>

        <?php else: ?>

            <div
                style="
                text-align:center;
                padding:80px 0;
                "
            >

                <h2
                    style="
                    color:#111827;
                    "
                >
                    Votre panier est vide
                </h2>

            </div>

        <?php endif; ?>

    </div>

</section>

</main>

<?php include 'includes/footer.php'; ?>