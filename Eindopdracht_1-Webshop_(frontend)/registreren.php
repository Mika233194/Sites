<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registreren</title>
    <link rel="stylesheet" href="registreren.css">
</head>

<body>
    <div class="auth-shell">
        <section class="auth-hero">
            <a class="back-link" href="index.php">&larr; Terug naar webshop</a>
            <p class="auth-kicker">Nieuw account</p>
            <h1>Maak je QZ-account aan</h1>
            <p class="auth-intro">Bewaar je favoriete producten, volg later je bestellingen en rond straks sneller af. De registratie hoeft nu nog niet echt te werken, maar de ervaring voelt alvast compleet.</p>

            <div class="auth-benefits">
                <div class="benefit-card">
                    <strong>Sneller bestellen</strong>
                    <span>Gegevens later automatisch invullen.</span>
                </div>
                <div class="benefit-card">
                    <strong>Overzicht houden</strong>
                    <span>Handig voor toekomstige bestellingen en favorieten.</span>
                </div>
            </div>
        </section>

        <section class="auth-card">
            <div class="card-header">
                <p class="card-kicker">Registreren</p>
                <h2>Jouw gegevens</h2>
                <p>Vul hieronder je gegevens in om een account aan te maken.</p>
            </div>

            <form method="POST" class="auth-form">
                <div class="form-grid form-grid-two">
                    <div class="form-field">
                        <label for="aanhef">Aanhef</label>
                        <select id="aanhef" name="aanhef" required>
                            <option value="">Kies...</option>
                            <option value="Dhr.">Dhr.</option>
                            <option value="Mevr.">Mevr.</option>
                        </select>
                    </div>

                    <div class="form-field">
                        <label for="geboortedatum">Geboortedatum</label>
                        <input id="geboortedatum" type="date" name="geboortedatum" required>
                    </div>
                </div>

                <div class="form-grid form-grid-three">
                    <div class="form-field">
                        <label for="voornaam">Voornaam</label>
                        <input id="voornaam" type="text" name="voornaam" required>
                    </div>

                    <div class="form-field">
                        <label for="tussenvoegsel">Tussenvoegsel</label>
                        <input id="tussenvoegsel" type="text" name="tussenvoegsel">
                    </div>

                    <div class="form-field">
                        <label for="achternaam">Achternaam</label>
                        <input id="achternaam" type="text" name="achternaam" required>
                    </div>
                </div>

                <div class="form-grid form-grid-two">
                    <div class="form-field">
                        <label for="email">E-mailadres</label>
                        <input id="email" type="email" name="email" placeholder="naam@email.nl" required>
                    </div>

                    <div class="form-field">
                        <label for="telefoon">Telefoonnummer</label>
                        <input id="telefoon" type="tel" name="telefoon" placeholder="06 12345678" required>
                    </div>
                </div>

                <div class="form-grid form-grid-two">
                    <div class="form-field form-field-wide">
                        <label for="straat">Straatnaam</label>
                        <input id="straat" type="text" name="straat" required>
                    </div>

                    <div class="form-field small-field">
                        <label for="huisnummer">Huisnummer</label>
                        <input id="huisnummer" type="number" name="huisnummer" required>
                    </div>
                </div>

                <div class="form-grid form-grid-two">
                    <div class="form-field">
                        <label for="postcode">Postcode</label>
                        <input id="postcode" type="text" name="postcode" placeholder="1234 AB" required>
                    </div>

                    <div class="form-field">
                        <label for="land">Land</label>
                        <input id="land" type="text" name="land" value="Nederland" required>
                    </div>
                </div>

                <div class="form-grid form-grid-two">
                    <div class="form-field">
                        <label for="wachtwoord">Wachtwoord</label>
                        <input id="wachtwoord" type="password" name="wachtwoord" placeholder="Minimaal 8 tekens" required>
                    </div>

                    <div class="form-field">
                        <label for="wachtwoord2">Herhaal wachtwoord</label>
                        <input id="wachtwoord2" type="password" name="wachtwoord2" placeholder="Herhaal je wachtwoord" required>
                    </div>
                </div>

                <label class="checkbox-row">
                    <input type="checkbox" required>
                    <span>Ik ga akkoord met de algemene voorwaarden en het aanmaken van een demo-account.</span>
                </label>

                <button type="submit" class="primary-button">Registreren</button>
            </form>

            <p class="switch-link">Heb je al een account? <a href="inloggen.php">Log hier in</a></p>
        </section>
    </div>

    <footer class="site-footer">
        <div class="footer-content">
            <div>
                <p class="footer-brand">QZ Webshop</p>
                <p class="footer-text">Maak eenvoudig een demo-account aan en bereid je webshopflow alvast netjes voor.</p>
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
