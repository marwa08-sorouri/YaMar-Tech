<?php include 'includes/functions.php'; ?>
<?php include 'includes/header.php'; ?>

<?php

$id = $_GET['id'] ?? 1;

$produit = getProduitById($id);

?>

<section class="container" style="padding:60px 0;">

    <?php if($produit): ?>

        <div class="hero">

            <div>

                <img src="assets/images/<?php echo $produit['image']; ?>">

            </div>
            <div class="hero-text">

                <h2>
                    <?php echo e($produit['nom']); ?>
                </h2>

                <p>
                    <?php echo e($produit['description']); ?>
                </p>

                <div class="price">
                    <?php echo e($produit['prix']); ?> DH
                </div>

                <a
                    href="panier.php?add=<?php echo $produit['id']; ?>"
                    class="btn"
                >
                    Ajouter au panier
                </a>

            </div>

        </div>

    <?php endif; ?>

</section>

<?php include 'includes/footer.php'; ?>