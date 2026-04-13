<?php
ob_start();
session_start();
$cart = $_SESSION['cart'] ?? [];
include_once 'productenarray.php';
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Winkelmand</title>
    <link rel="stylesheet" href="winkelmand.css">
</head>

<body>
    <div class="cart-shell">
        <header class="cart-header">
            <a class="back-link" href="index.php">&larr; Verder winkelen</a>
            <p class="cart-kicker">Uw bestelling</p>
            <h1>Winkelmand</h1>
            <p class="cart-intro">Controleer uw gekozen producten, pas aantallen aan en rond daarna eenvoudig uw
                bestelling af.</p>
        </header>

        <?php $total = 0; ?>

        <?php if ($cart): ?>
            <div class="cart-layout">
                <section class="cart-list">
                    <?php foreach ($cart as $id => $item): ?>
                        <?php
                        $name = $item['name'];
                        $price = (float) $item['price'];
                        $qty = (int) $item['qty'];
                        $subtotal = $price * $qty;
                        $total += $subtotal;
                        $product = findProductById($producten, (int) $id);
                        ?>

                        <article class="cart-item">
                            <div class="cart-image-wrap">
                                <?php if ($product): ?>
                                    <img src="<?= htmlspecialchars($product['afbeelding']); ?>"
                                        alt="<?= htmlspecialchars($name); ?>">
                                <?php else: ?>
                                    <div class="cart-image-fallback">QZ</div>
                                <?php endif; ?>
                            </div>

                            <div class="cart-item-main">
                                <div class="cart-copy">
                                    <p class="cart-item-label">Product</p>
                                    <h2><?= htmlspecialchars($name); ?></h2>
                                    <p class="cart-item-meta">Prijs per stuk: &euro;<?= number_format($price, 2, ',', '.'); ?>
                                    </p>
                                    <p class="cart-item-meta">Subtotaal: &euro;<?= number_format($subtotal, 2, ',', '.'); ?></p>
                                </div>

                                <div class="cart-controls">
                                    <button class="qty-button" onclick="update('minus','<?= $id ?>')" <?= $qty <= 1 ? 'disabled' : ''; ?>>-</button>
                                    <span class="qty-value"><?= $qty; ?></span>
                                    <button class="qty-button" onclick="update('plus','<?= $id ?>')">+</button>
                                    <button class="delete-button" onclick="update('delete','<?= $id ?>')">Verwijder</button>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </section>

                <aside class="cart-summary">
                    <p class="summary-kicker">Overzicht</p>
                    <h2>Bestelsamenvatting</h2>
                    <div class="summary-row">
                        <span>Aantal producten</span>
                        <strong><?= array_sum(array_column($cart, 'qty')); ?></strong>
                    </div>
                    <div class="summary-row">
                        <span>Verzendkosten</span>
                        <strong>Gratis</strong>
                    </div>
                    <div class="summary-total">
                        <span>Totaal</span>
                        <strong>&euro;<?= number_format($total, 2, ',', '.'); ?></strong>
                    </div>
                    <a class="checkout-button" href="checkout.php">Doorgaan naar afrekenen</a>
                </aside>
            </div>
        <?php else: ?>
            <section class="empty-cart">
                <div class="empty-icon">QZ</div>
                <h2>Uw winkelmand is nog leeg</h2>
                <p>Kies eerst een iPhone in de webshop en kom daarna hier terug om uw bestelling af te ronden.</p>
                <a class="shop-button" href="index.php">Bekijk producten</a>
            </section>
        <?php endif; ?>
    </div>

    <footer class="site-footer">
        <div class="footer-content">
            <div>
                <p class="footer-brand">QZ Webshop</p>
                <p class="footer-text">Een overzichtelijke winkelmand en een soepele route van kiezen naar afrekenen.
                </p>
            </div>
            <div class="footer-links">
                <a href="index.php">Home</a>
                <a href="detail.php?id=1">Productdetails</a>
                <a href="inloggen.php">Inloggen</a>
                <a href="registreren.php">Registreren</a>
            </div>
        </div>
    </footer>

    <script>
        function update(action, id) {
            fetch("cart_action.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ action, id })
            }).then(() => {
                location.reload();
            });
        }
    </script>
</body>

</html>