<?php include 'includes/functions.php'; ?>
<?php include 'includes/header.php'; ?>

<?php

$produits = getProduits();

?>

<section class="container">

    <h2 class="section-title">
        Nos Produits
    </h2>

    <div class="products">

        <?php foreach($produits as $produit): ?>

            <div class="product-card">

                <img src="assets/images/<?php echo $produit['image']; ?>">

                <div class="product-info">
                     <h3>
                        <?php echo e($produit['nom']); ?>
                    </h3>

                    <p>
                        <?php echo e($produit['description']); ?>
                    </p>

                    <div class="price">
                        <?php echo e($produit['prix']); ?> DH
                    </div>

                    <a href="produit.php?id=<?php echo $produit['id']; ?>" class="btn">
                        Voir Détails
                    </a>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</section>

<?php include 'includes/footer.php'; ?>


