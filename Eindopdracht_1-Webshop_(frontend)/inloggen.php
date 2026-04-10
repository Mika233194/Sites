<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inloggen</title>
    <link rel="stylesheet" href="registreren.css">
</head>

<body>
    <div class="auth-shell auth-shell-login">
        <section class="auth-hero">
            <a class="back-link" href="index.php">&larr; Terug naar webshop</a>
            <p class="auth-kicker">Welkom terug</p>
            <h1>Log in op je QZ-account</h1>
            <p class="auth-intro">Deze pagina is alvast klaar voor later. Zonder database werkt het nog niet echt, maar de hele flow en opmaak staan al netjes klaar.</p>

            <div class="auth-benefits">
                <div class="benefit-card">
                    <strong>Sneller terug</strong>
                    <span>Direct naar je winkelmand en favoriete producten.</span>
                </div>
                <div class="benefit-card">
                    <strong>Rustige flow</strong>
                    <span>Dezelfde stijl als de rest van de webshop.</span>
                </div>
            </div>
        </section>

        <section class="auth-card auth-card-login">
            <div class="card-header">
                <p class="card-kicker">Inloggen</p>
                <h2>Fijn dat je er bent</h2>
                <p>Vul je e-mailadres en wachtwoord in om verder te gaan.</p>
            </div>

            <form method="POST" class="auth-form">
                <div class="form-field">
                    <label for="login-email">E-mailadres</label>
                    <input id="login-email" type="email" name="email" placeholder="naam@email.nl" required>
                </div>

                <div class="form-field">
                    <label for="login-password">Wachtwoord</label>
                    <input id="login-password" type="password" name="wachtwoord" placeholder="Voer je wachtwoord in" required>
                </div>

                <div class="inline-row">
                    <label class="checkbox-row compact">
                        <input type="checkbox" name="onthouden">
                        <span>Ingelogd blijven</span>
                    </label>
                    <a class="text-link" href="#">Wachtwoord vergeten?</a>
                </div>

                <button type="submit" class="primary-button">Inloggen</button>
            </form>

            <div class="demo-note">
                <strong>Demo-opmerking</strong>
                <p>Deze inlogpagina is visueel klaar, maar nog niet gekoppeld aan een database of echte gebruikersaccounts.</p>
            </div>

            <p class="switch-link">Nog geen account? <a href="registreren.php">Maak er hier een aan</a></p>
        </section>
    </div>

    <footer class="site-footer">
        <div class="footer-content">
            <div>
                <p class="footer-brand">QZ Webshop</p>
                <p class="footer-text">Een rustige inlogervaring die klaarstaat voor een latere koppeling met echte accounts.</p>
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
