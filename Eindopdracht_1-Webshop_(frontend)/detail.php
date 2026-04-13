<?php
session_start();
include_once 'productenarray.php';

$productId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$product = findProductById($producten, $productId);

if (!$product) {
    http_response_code(404);
}

$details = $product ? buildProductSpecs($product) : null;
$relatedProducts = [];

if ($product) {
    $recentlyViewed = $_SESSION['recently_viewed'] ?? [];
    $recentlyViewed = array_values(array_filter($recentlyViewed, fn($id) => (int) $id !== (int) $product['id']));
    array_unshift($recentlyViewed, (int) $product['id']);
    $_SESSION['recently_viewed'] = array_slice($recentlyViewed, 0, 6);

    $relatedProducts = array_values(array_filter($producten, function ($item) use ($product) {
        return (int) $item['id'] !== (int) $product['id'] && $item['categorie'] === $product['categorie'];
    }));

    $relatedProducts = array_slice($relatedProducts, 0, 3);
}

$recentlyViewedProducts = [];

if (!empty($_SESSION['recently_viewed'])) {
    foreach ($_SESSION['recently_viewed'] as $recentId) {
        if ((int) $recentId === $productId) {
            continue;
        }

        $recentProduct = findProductById($producten, (int) $recentId);

        if ($recentProduct) {
            $recentlyViewedProducts[] = $recentProduct;
        }
    }

    $recentlyViewedProducts = array_slice($recentlyViewedProducts, 0, 3);
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $product ? htmlspecialchars($product['name']) : 'Product niet gevonden'; ?></title>
    <link rel="stylesheet" href="detail.css">
</head>
<body>
    <div class="page-shell">
        <a class="back-link" href="index.php">&larr; Terug naar webshop</a>

        <?php if (!$product): ?>
            <section class="not-found">
                <h1>Product niet gevonden</h1>
                <p>Dit product bestaat niet of is niet meer beschikbaar.</p>
            </section>
        <?php else: ?>
            <section class="hero-card">
                <div class="hero-image">
                    <img src="<?= htmlspecialchars($product['afbeelding']); ?>" alt="<?= htmlspecialchars($product['name']); ?>">
                </div>

                <div class="hero-content">
                    <span class="eyebrow">Apple iPhone <?= htmlspecialchars($product['categorie']); ?></span>
                    <h1><?= htmlspecialchars($product['name']); ?></h1>
                    <p class="lead"><?= htmlspecialchars($details['korte_omschrijving']); ?></p>

                    <div class="price-block">
                        <strong>&euro;<?= number_format((float) $product['price'], 2, ',', '.'); ?></strong>
                        <span>Inclusief btw</span>
                    </div>

                    <ul class="highlight-list">
                        <?php foreach ($details['highlights'] as $highlight): ?>
                            <li><?= htmlspecialchars($highlight); ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="cta-row">
                        <a class="primary-button" href="cart.php">Naar winkelmand</a>
                        <a class="secondary-button" href="index.php">Verder winkelen</a>
                    </div>
                </div>
            </section>

            <section class="spec-card">
                <h2>Specificaties</h2>

                <div class="spec-grid">
                    <?php foreach ($details['specificaties'] as $label => $value): ?>
                        <div class="spec-item">
                            <span class="spec-label"><?= htmlspecialchars($label); ?></span>
                            <span class="spec-value"><?= htmlspecialchars($value); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="info-strip">
                <div class="info-tile">
                    <strong>Direct leverbaar</strong>
                    <span><?= htmlspecialchars($details['specificaties']['Levertijd']); ?></span>
                </div>
                <div class="info-tile">
                    <strong>Garantie</strong>
                    <span><?= htmlspecialchars($details['specificaties']['Garantie']); ?></span>
                </div>
                <div class="info-tile">
                    <strong>Premium service</strong>
                    <span>Gratis verzending en nette support na uw aankoop.</span>
                </div>
            </section>

            <?php if ($relatedProducts): ?>
                <section class="related-card">
                    <h2>Vergelijkbare modellen</h2>
                    <div class="related-grid">
                        <?php foreach ($relatedProducts as $relatedProduct): ?>
                            <article class="related-item">
                                <img src="<?= htmlspecialchars($relatedProduct['afbeelding']); ?>" alt="<?= htmlspecialchars($relatedProduct['name']); ?>">
                                <h3><?= htmlspecialchars($relatedProduct['name']); ?></h3>
                                <p>&euro;<?= number_format((float) $relatedProduct['price'], 2, ',', '.'); ?></p>
                                <a class="secondary-button" href="detail.php?id=<?= $relatedProduct['id']; ?>">Bekijk product</a>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <?php if ($recentlyViewedProducts): ?>
                <section class="related-card recent-card">
                    <h2>Recent bekeken</h2>
                    <div class="related-grid">
                        <?php foreach ($recentlyViewedProducts as $recentProduct): ?>
                            <article class="related-item">
                                <img src="<?= htmlspecialchars($recentProduct['afbeelding']); ?>" alt="<?= htmlspecialchars($recentProduct['name']); ?>">
                                <h3><?= htmlspecialchars($recentProduct['name']); ?></h3>
                                <p>&euro;<?= number_format((float) $recentProduct['price'], 2, ',', '.'); ?></p>
                                <a class="secondary-button" href="detail.php?id=<?= $recentProduct['id']; ?>">Open opnieuw</a>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <footer class="site-footer">
        <div class="footer-content">
            <div>
                <p class="footer-brand">QZ Webshop</p>
                <p class="footer-text">Vergelijk modellen, bekijk realistische specificaties en shop met een helder overzicht.</p>
            </div>
            <div class="footer-links">
                <a href="index.php">Home</a>
                <a href="cart.php">Winkelmand</a>
                <a href="inloggen.php">Inloggen</a>
                <a href="registreren.php">Registreren</a>
            </div>
        </div>
    </footer>
</body>
</html>
