<?php
session_start();

include_once 'productenarray.php';

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    header('Location: cart.php');
    exit;
}

$errors = [];
$formData = [
    'voornaam' => '',
    'achternaam' => '',
    'email' => '',
    'telefoon' => '',
    'straat' => '',
    'huisnummer' => '',
    'postcode' => '',
    'plaats' => '',
    'betaalmethode' => 'iDEAL',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formData as $key => $value) {
        $formData[$key] = trim($_POST[$key] ?? '');
    }

    foreach (['voornaam', 'achternaam', 'email', 'straat', 'huisnummer', 'postcode', 'plaats', 'betaalmethode'] as $field) {
        if ($formData[$field] === '') {
            $errors[] = 'Vul alle verplichte velden in.';
            break;
        }
    }

    if (!$errors) {
        $items = [];
        $total = 0;
        $itemCount = 0;

        foreach ($cart as $id => $item) {
            $price = (float) $item['price'];
            $qty = (int) $item['qty'];
            $subtotal = $price * $qty;

            $items[] = [
                'id' => (int) $id,
                'name' => $item['name'],
                'price' => $price,
                'qty' => $qty,
                'subtotal' => $subtotal,
            ];

            $total += $subtotal;
            $itemCount += $qty;
        }

        $_SESSION['last_order'] = [
            'order_number' => 'QZ-' . date('Ymd') . '-' . random_int(1000, 9999),
            'customer' => $formData,
            'items' => $items,
            'item_count' => $itemCount,
            'total' => $total,
            'created_at' => date('d-m-Y H:i'),
        ];

        $_SESSION['cart'] = [];

        header('Location: bedankt.php');
        exit;
    }
}

$summaryItems = [];
$total = 0;
$itemCount = 0;

foreach ($cart as $id => $item) {
    $price = (float) $item['price'];
    $qty = (int) $item['qty'];
    $subtotal = $price * $qty;
    $total += $subtotal;
    $itemCount += $qty;

    $summaryItems[] = [
        'name' => $item['name'],
        'qty' => $qty,
        'subtotal' => $subtotal,
    ];
}
?>
<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Afrekenen</title>
    <link rel="stylesheet" href="checkout.css">
</head>

<body>
    <div class="checkout-shell">
        <header class="checkout-header">
            <a class="back-link" href="cart.php">&larr; Terug naar winkelmand</a>
            <p class="checkout-kicker">Afrekenen</p>
            <h1>Rond je bestelling af</h1>
            <p class="checkout-intro">Vul je gegevens in, kies een betaalmethode en plaats daarna je bestelling. Deze checkout werkt zonder database en gebruikt alleen de sessie.</p>
        </header>

        <div class="checkout-layout">
            <section class="checkout-form-card">
                <div class="card-header">
                    <p class="card-kicker">Gegevens</p>
                    <h2>Factuur- en verzendgegevens</h2>
                </div>

                <?php if ($errors): ?>
                    <div class="message-box">
                        <?= htmlspecialchars($errors[0]); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="checkout-form">
                    <div class="form-grid form-grid-two">
                        <div class="form-field">
                            <label for="voornaam">Voornaam</label>
                            <input id="voornaam" type="text" name="voornaam" value="<?= htmlspecialchars($formData['voornaam']); ?>" required>
                        </div>

                        <div class="form-field">
                            <label for="achternaam">Achternaam</label>
                            <input id="achternaam" type="text" name="achternaam" value="<?= htmlspecialchars($formData['achternaam']); ?>" required>
                        </div>
                    </div>

                    <div class="form-grid form-grid-two">
                        <div class="form-field">
                            <label for="email">E-mailadres</label>
                            <input id="email" type="email" name="email" value="<?= htmlspecialchars($formData['email']); ?>" required>
                        </div>

                        <div class="form-field">
                            <label for="telefoon">Telefoonnummer</label>
                            <input id="telefoon" type="tel" name="telefoon" value="<?= htmlspecialchars($formData['telefoon']); ?>">
                        </div>
                    </div>

                    <div class="form-grid address-grid">
                        <div class="form-field street-field">
                            <label for="straat">Straat</label>
                            <input id="straat" type="text" name="straat" value="<?= htmlspecialchars($formData['straat']); ?>" required>
                        </div>

                        <div class="form-field number-field">
                            <label for="huisnummer">Huisnummer</label>
                            <input id="huisnummer" type="text" name="huisnummer" value="<?= htmlspecialchars($formData['huisnummer']); ?>" required>
                        </div>
                    </div>

                    <div class="form-grid form-grid-two">
                        <div class="form-field">
                            <label for="postcode">Postcode</label>
                            <input id="postcode" type="text" name="postcode" value="<?= htmlspecialchars($formData['postcode']); ?>" required>
                        </div>

                        <div class="form-field">
                            <label for="plaats">Plaats</label>
                            <input id="plaats" type="text" name="plaats" value="<?= htmlspecialchars($formData['plaats']); ?>" required>
                        </div>
                    </div>

                    <div class="form-field payment-field">
                        <span class="field-label">Betaalmethode</span>
                        <div class="payment-options">
                            <?php
                            $paymentDescriptions = [
                                'iDEAL' => 'Direct betalen via je bank.',
                                'Creditcard' => 'Snel en vertrouwd met Visa of Mastercard.',
                                'PayPal' => 'Afrekenen via je PayPal-account.',
                                'Achteraf betalen' => 'Eerst ontvangen, daarna betalen.',
                            ];
                            ?>
                            <?php foreach ($paymentDescriptions as $method => $description): ?>
                                <label class="payment-option">
                                    <input
                                        type="radio"
                                        name="betaalmethode"
                                        value="<?= htmlspecialchars($method); ?>"
                                        <?= $formData['betaalmethode'] === $method ? 'checked' : ''; ?>
                                        required>
                                    <span class="payment-option-box">
                                        <span class="payment-option-top">
                                            <span class="payment-dot"></span>
                                            <span class="payment-name"><?= htmlspecialchars($method); ?></span>
                                        </span>
                                        <span class="payment-description"><?= htmlspecialchars($description); ?></span>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <button class="place-order-button" type="submit">Bestelling plaatsen</button>
                </form>
            </section>

            <aside class="summary-card">
                <p class="card-kicker">Overzicht</p>
                <h2>Jouw bestelling</h2>

                <div class="summary-list">
                    <?php foreach ($summaryItems as $summaryItem): ?>
                        <div class="summary-item">
                            <div>
                                <strong><?= htmlspecialchars($summaryItem['name']); ?></strong>
                                <span><?= $summaryItem['qty']; ?>x</span>
                            </div>
                            <strong>&euro;<?= number_format($summaryItem['subtotal'], 2, ',', '.'); ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="summary-row">
                    <span>Aantal producten</span>
                    <strong><?= $itemCount; ?></strong>
                </div>
                <div class="summary-row">
                    <span>Verzendkosten</span>
                    <strong>Gratis</strong>
                </div>
                <div class="summary-total">
                    <span>Totaal</span>
                    <strong>&euro;<?= number_format($total, 2, ',', '.'); ?></strong>
                </div>
            </aside>
        </div>
    </div>

    <footer class="site-footer">
        <div class="footer-content">
            <div>
                <p class="footer-brand">QZ Webshop</p>
                <p class="footer-text">Van winkelmand naar checkout en daarna netjes door naar je bevestiging.</p>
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
