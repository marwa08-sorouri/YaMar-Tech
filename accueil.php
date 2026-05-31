<section class="hero">
    <div class="hero-content">
        <span class="hero-badge">Nouvelle collection 2026</span>
        <h1>Le futur du <span>gaming</span> &amp; tech</h1>
        <p class="hero-desc">
            Périphériques haut de gamme, composants performants et accessoires pensés pour les passionnés d'informatique.
        </p>
        <div class="hero-actions">
            <a href="index.php?page=menu" class="btn btn-primary">Découvrir les produits</a>
            <a href="index.php?page=newsletter" class="btn btn-secondary">S'inscrire à la newsletter</a>
        </div>
    </div>
    <div class="hero-visual">
        <figure class="hero-photo">
            <img
                src="images/products/hero-setup.jpg"
                alt="Setup gaming premium Y&amp;M Tech"
                width="900"
                height="600"
                fetchpriority="high"
                decoding="async"
            >
        </figure>
    </div>
</section>

<section>
    <h2 class="section-title">Pourquoi Y&amp;M Tech ?</h2>
    <div class="features">
        <article class="feature-card">
            <div class="feature-icon" aria-hidden="true">⚡</div>
            <h3>Performance extrême</h3>
            <p>Matériel sélectionné pour le gaming compétitif et la création de contenu.</p>
        </article>
        <article class="feature-card">
            <div class="feature-icon" aria-hidden="true">🛡️</div>
            <h3>Garantie 2 ans</h3>
            <p>Protection complète sur tous nos produits électroniques.</p>
        </article>
        <article class="feature-card">
            <div class="feature-icon" aria-hidden="true">🚀</div>
            <h3>Livraison express</h3>
            <p>Expédition sous 24h pour toute commande passée avant 14h.</p>
        </article>
    </div>
</section>

<section>
    <h2 class="section-title">Produits populaires</h2>
    <div class="product-grid">
        <?php foreach (array_slice(getProducts(), 0, 3) as $product): ?>
            <?php include __DIR__ . '/../includes/product-card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>
