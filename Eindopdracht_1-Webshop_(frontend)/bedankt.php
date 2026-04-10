<?php
session_start();

$order = $_SESSION['last_order'] ?? null;

if (!$order) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bedankt voor je bestelling</title>
    <link rel="stylesheet" href="checkout.css">
</head>

<body>
    <div class="checkout-shell">
        <section class="thankyou-card">
            <p class="checkout-kicker">Bestelling voltooid</p>
            <h1>Bedankt voor je bestelling</h1>
            <p class="thankyou-text">Je bestelling is succesvol geplaatst. In een echte webshop zou je nu een e-mailbevestiging ontvangen, maar voor deze demo laten we alles netjes op deze pagina zien.</p>

            <div class="thankyou-grid">
                <div class="thankyou-panel">
                    <p class="panel-label">Bestelnummer</p>
                    <strong><?= htmlspecialchars($order['order_number']); ?></strong>
                </div>
                <div class="thankyou-panel">
                    <p class="panel-label">Datum</p>
                    <strong><?= htmlspecialchars($order['created_at']); ?></strong>
                </div>
                <div class="thankyou-panel">
                    <p class="panel-label">Naam</p>
                    <strong><?= htmlspecialchars($order['customer']['voornaam'] . ' ' . $order['customer']['achternaam']); ?></strong>
                </div>
                <div class="thankyou-panel">
                    <p class="panel-label">Totaal</p>
                    <strong>&euro;<?= number_format((float) $order['total'], 2, ',', '.'); ?></strong>
                </div>
            </div>

            <section class="thankyou-summary">
                <h2>Bestelde producten</h2>
                <?php foreach ($order['items'] as $item): ?>
                    <div class="summary-item">
                        <div>
                            <strong><?= htmlspecialchars($item['name']); ?></strong>
                            <span><?= (int) $item['qty']; ?>x</span>
                        </div>
                        <strong>&euro;<?= number_format((float) $item['subtotal'], 2, ',', '.'); ?></strong>
                    </div>
                <?php endforeach; ?>
            </section>

            <div class="thankyou-actions">
                <a class="place-order-button" href="index.php">Verder winkelen</a>
                <a class="secondary-link" href="cart.php">Terug naar winkelmand</a>
            </div>
        </section>
    </div>

    <footer class="site-footer">
        <div class="footer-content">
            <div>
                <p class="footer-brand">QZ Webshop</p>
                <p class="footer-text">Bedankt voor je demo-bestelling. De flow is nu compleet van product tot bevestiging.</p>
            </div>
            <div class="footer-links">
                <a href="index.php">Home</a>
                <a href="detail.php?id=1">Productdetails</a>
                <a href="inloggen.php">Inloggen</a>
                <a href="registreren.php">Registreren</a>
            </div>
        </div>
    </footer>
</body>

</html>
