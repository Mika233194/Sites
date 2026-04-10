<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QZ Webshop</title>
    <link rel="stylesheet" href="style.css">

    <?php
    include_once 'productenarray.php';

    $zoek = $_GET['zoek'] ?? '';
    $zoek = strtolower(trim($zoek));

    if ($zoek !== '') {
        $producten = array_filter($producten, function ($p) use ($zoek) {
            return strpos(strtolower($p['name']), $zoek) !== false;
        });
    }
    ?>
</head>

<body>
    <div class="page-shell">
        <header class="site-header">
            <div class="topnav">
                <div class="brand-group">
                    <img src="QZ_logo.png" alt="QZ Webshop logo" class="logo">
                    <div>
                        <p class="brand-kicker">Premium smartphones</p>
                        <h1 class="header">QZ Webshop</h1>
                    </div>
                </div>

                <div class="nav-actions">
                    <a class="active" href="cart.php">Winkelmand</a>
                    <a href="inloggen.php">Inloggen</a>
                    <a href="registreren.php">Registreren</a>
                    <input type="text" id="searchInput" placeholder="Zoek jouw iPhone">
                </div>
            </div>

            <section class="hero-banner">
                <div class="hero-copy">
                    <p class="eyebrow">Nieuwe collectie</p>
                    <h2>Vind snel de iPhone die past bij jouw budget en opslag.</h2>
                    <p class="hero-text">Gebruik de filters hieronder om modellen, opslag en prijs te vergelijken. Alles staat overzichtelijk op een rustige, moderne pagina.</p>
                </div>

                <div class="hero-stats">
                    <div class="stat-card">
                        <strong><?= count($producten); ?></strong>
                        <span>modellen beschikbaar</span>
                    </div>
                    <div class="stat-card">
                        <strong>Vanaf &euro;499</strong>
                        <span>instap tot premium</span>
                    </div>
                </div>
            </section>
        </header>

        <section class="filter-section">
            <div class="filter-toolbar">
                <button type="button" class="button" onclick="toggleprice()">Prijs</button>
                <button type="button" class="button" onclick="toggleOpslag()">Opslag</button>
                <button type="button" class="button" onclick="toggleCategorie()">Categorie</button>
                <button type="button" class="button button-secondary" onclick="resetFilters()">Reset filters</button>
            </div>

            <div class="filter-panels">
                <div id="priceFilter" class="price-filter">
                    <label class="filter-title">Prijs</label>

                    <div class="price-inputs">
                        <input type="number" id="minInput" min="0" max="1849" step="1" placeholder="Min &euro;0">
                        <input type="number" id="maxInput" min="0" max="1849" step="1" placeholder="Max &euro;1849">
                    </div>

                    <label class="price-label">&euro;<span id="minWaarde">0</span> - &euro;<span id="maxWaarde">1849</span></label>

                    <div class="range-container">
                        <div class="range-track" id="rangeTrack"></div>
                        <input type="range" id="minprice" min="0" max="1849" step="1" value="0">
                        <input type="range" id="maxprice" min="0" max="1849" step="1" value="1849">
                    </div>
                </div>

                <div id="GBfilter" class="GB-filter">
                    <label class="filter-title">Opslag</label>
                    <label><input type="checkbox" name="64GB">64GB</label>
                    <label><input type="checkbox" name="128GB">128GB</label>
                    <label><input type="checkbox" name="256GB">256GB</label>
                    <label><input type="checkbox" name="512GB">512GB</label>
                    <label><input type="checkbox" name="1TB">1TB</label>
                    <label><input type="checkbox" name="2TB">2TB</label>
                </div>

                <div id="categorieFilter" class="categorie-filter">
                    <label class="filter-title">Categorie</label>
                    <label><input type="checkbox" name="11">Iphone 11</label>
                    <label><input type="checkbox" name="12">Iphone 12</label>
                    <label><input type="checkbox" name="13">Iphone 13</label>
                    <label><input type="checkbox" name="14">Iphone 14</label>
                    <label><input type="checkbox" name="15">Iphone 15</label>
                    <label><input type="checkbox" name="16">Iphone 16</label>
                    <label><input type="checkbox" name="17">Iphone 17</label>
                </div>
            </div>
        </section>

        <section class="results-bar">
            <p class="results-text"><span id="visibleCount"><?= count($producten); ?></span> producten zichtbaar</p>
            <div class="sort-box">
                <label for="sortSelect">Sorteer op</label>
                <select id="sortSelect">
                    <option value="default">Standaard</option>
                    <option value="price-asc">Prijs laag naar hoog</option>
                    <option value="price-desc">Prijs hoog naar laag</option>
                    <option value="name-asc">Naam A-Z</option>
                </select>
            </div>
        </section>

        <main class="container">
            <?php foreach ($producten as $product): ?>
                <article class="product"
                    data-id="<?= $product['id']; ?>"
                    data-name="<?= htmlspecialchars($product['name']); ?>"
                    data-price="<?= $product['price']; ?>"
                    data-opslag="<?= $product['opslag']; ?>"
                    data-categorie="<?= $product['categorie']; ?>">
                    <div class="product-image-wrap">
                        <img src="<?= $product['afbeelding']; ?>" alt="<?= htmlspecialchars($product['name']); ?>">
                    </div>
                    <span class="product-badge">iPhone <?= htmlspecialchars($product['categorie']); ?></span>
                    <h2><?= htmlspecialchars($product['name']); ?></h2>
                    <p class="product-price">&euro;<?= number_format((float) $product['price'], 2, '.', '.'); ?></p>
                    <p class="product-meta"><?= htmlspecialchars($product['opslag']); ?> opslag</p>
                    <a class="detail-link" href="detail.php?id=<?= $product['id']; ?>">Bekijk details</a>
                    <button class="knop" onclick="addToCart(this)">Add to cart</button>
                </article>
            <?php endforeach; ?>
        </main>

        <section id="emptyState" class="empty-results hidden-state">
            <h3>Geen producten gevonden</h3>
            <p>Probeer een andere prijs, opslag, categorie of zoekterm om meer resultaten te zien.</p>
        </section>

        <section class="service-strip">
            <article class="service-card">
                <strong>Gratis verzending</strong>
                <span>Alle bestellingen worden zonder extra verzendkosten verwerkt.</span>
            </article>
            <article class="service-card">
                <strong>Helder vergelijken</strong>
                <span>Filter, sorteer en bekijk details zonder onnodige afleiding.</span>
            </article>
            <article class="service-card">
                <strong>Snelle flow</strong>
                <span>Van product naar checkout en bedankpagina in een nette ervaring.</span>
            </article>
        </section>
    </div>

    <div id="cart" class="cart hidden">
        <h2>Winkelmand</h2>
        <div id="cartItems"></div>
        <h3>Totaal: &euro;<span id="cartTotal">0</span></h3>
    </div>

    <footer class="site-footer">
        <div class="footer-content">
            <div>
                <p class="footer-brand">QZ Webshop</p>
                <p class="footer-text">Premium iPhones, duidelijke specificaties en een rustige shop-ervaring op elk scherm.</p>
            </div>
            <div class="footer-links">
                <a href="index.php">Home</a>
                <a href="cart.php">Winkelmand</a>
                <a href="inloggen.php">Inloggen</a>
                <a href="registreren.php">Registreren</a>
            </div>
        </div>
    </footer>

    <script>
        function toggleprice() {
            document.getElementById("priceFilter").classList.toggle("open");
        }

        function toggleOpslag() {
            document.getElementById("GBfilter").classList.toggle("open");
        }

        function toggleCategorie() {
            document.getElementById("categorieFilter").classList.toggle("open");
        }

        function toggleCart() {
            document.getElementById("cart").classList.toggle("hidden");
        }

        function resetFilters() {
            document.getElementById("minInput").value = 0;
            document.getElementById("maxInput").value = 1849;
            document.getElementById("minprice").value = 0;
            document.getElementById("maxprice").value = 1849;
            document.getElementById("searchInput").value = "";

            document.querySelectorAll('#GBfilter input, #categorieFilter input').forEach(input => {
                input.checked = false;
            });

            if (window.applyScheduledFilter) {
                window.applyScheduledFilter(0, 1849);
            }
        }

        window.onload = function() {
            const MAX_PRICE = 1849;
            const minSlider = document.getElementById("minprice");
            const maxSlider = document.getElementById("maxprice");
            const minInput = document.getElementById("minInput");
            const maxInput = document.getElementById("maxInput");
            const minWaarde = document.getElementById("minWaarde");
            const maxWaarde = document.getElementById("maxWaarde");
            const track = document.getElementById("rangeTrack");
            const searchInput = document.getElementById("searchInput");
            const products = Array.from(document.querySelectorAll(".product"));
            const visibleCount = document.getElementById("visibleCount");
            const emptyState = document.getElementById("emptyState");
            const sortSelect = document.getElementById("sortSelect");
            const container = document.querySelector(".container");
            let frameId = null;

            products.forEach((product, index) => {
                product.dataset.defaultOrder = index;
            });

            function clampPrice(value) {
                if (Number.isNaN(value)) {
                    return 0;
                }

                return Math.min(MAX_PRICE, Math.max(0, value));
            }

            function updateFilter(min, max) {
                min = clampPrice(min);
                max = clampPrice(max);

                if (min > max) {
                    [min, max] = [max, min];
                }

                minSlider.value = min;
                maxSlider.value = max;
                minInput.value = min;
                maxInput.value = max;

                minWaarde.innerText = min;
                maxWaarde.innerText = max;

                const percentMin = (min / minSlider.max) * 100;
                const percentMax = (max / maxSlider.max) * 100;

                track.style.left = percentMin + "%";
                track.style.width = (percentMax - percentMin) + "%";

                const opslagChecked = Array.from(document.querySelectorAll('#GBfilter input:checked'))
                    .map(cb => cb.name);

                const categorieChecked = Array.from(document.querySelectorAll('#categorieFilter input:checked'))
                    .map(cb => cb.name);

                let shownCount = 0;

                products.forEach(product => {
                    let price = parseFloat(product.dataset.price);
                    let opslag = product.dataset.opslag.replace(/\s/g, '').toUpperCase();
                    let categorie = product.dataset.categorie;
                    let searchValue = searchInput.value.toLowerCase();

                    let searchMatch =
                        searchValue === "" ||
                        product.querySelector("h2").innerText.toLowerCase().includes(searchValue);

                    let priceMatch = price >= min && price <= max;

                    let opslagMatch =
                        opslagChecked.length === 0 ||
                        opslagChecked
                        .map(x => x.replace(/\s/g, '').toUpperCase())
                        .includes(opslag.toUpperCase());

                    let categorieMatch = categorieChecked.length === 0 || categorieChecked.includes(categorie);

                    const isVisible = priceMatch && opslagMatch && categorieMatch && searchMatch;
                    product.style.display = isVisible ? "flex" : "none";

                    if (isVisible) {
                        shownCount++;
                    }
                });

                visibleCount.innerText = shownCount;
                emptyState.classList.toggle("hidden-state", shownCount !== 0);
            }

            function scheduleFilterUpdate(min, max) {
                const nextMin = clampPrice(min);
                const nextMax = clampPrice(max);

                if (frameId !== null) {
                    cancelAnimationFrame(frameId);
                }

                frameId = requestAnimationFrame(() => {
                    updateFilter(nextMin, nextMax);
                    frameId = null;
                });
            }

            function sortProducts(mode) {
                const sortedProducts = [...products].sort((a, b) => {
                    if (mode === "price-asc") {
                        return Number(a.dataset.price) - Number(b.dataset.price);
                    }

                    if (mode === "price-desc") {
                        return Number(b.dataset.price) - Number(a.dataset.price);
                    }

                    if (mode === "name-asc") {
                        return a.dataset.name.localeCompare(b.dataset.name);
                    }

                    return Number(a.dataset.defaultOrder) - Number(b.dataset.defaultOrder);
                });

                sortedProducts.forEach(product => container.appendChild(product));
            }

            window.applyScheduledFilter = scheduleFilterUpdate;

            minSlider.oninput = () => scheduleFilterUpdate(+minSlider.value, +maxSlider.value);
            maxSlider.oninput = () => scheduleFilterUpdate(+minSlider.value, +maxSlider.value);
            minInput.oninput = () => scheduleFilterUpdate(+(minInput.value || 0), +(maxInput.value || 0));
            maxInput.oninput = () => scheduleFilterUpdate(+(minInput.value || 0), +(maxInput.value || 0));

            document.querySelectorAll('#GBfilter input').forEach(cb => {
                cb.onchange = () => scheduleFilterUpdate(+minSlider.value, +maxSlider.value);
            });

            document.querySelectorAll('#categorieFilter input').forEach(cb => {
                cb.onchange = () => scheduleFilterUpdate(+minSlider.value, +maxSlider.value);
            });

            searchInput.oninput = () => scheduleFilterUpdate(+minSlider.value, +maxSlider.value);
            sortSelect.onchange = () => sortProducts(sortSelect.value);
            updateFilter(0, MAX_PRICE);
        };

        let cart = {};

        fetch("cart_action.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    action: "get"
                })
            })
            .then(res => res.json())
            .then(data => {
                cart = data;
                renderCart();
            });

        function addToCart(button) {
            let product = button.closest(".product");
            let id = product.dataset.id;
            let name = product.dataset.name;
            let price = product.dataset.price;

            fetch("cart_action.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        action: "add",
                        id,
                        name,
                        price
                    })
                })
                .then(res => res.json())
                .then(data => {
                    cart = data;
                    renderCart();
                });
        }

        function renderCart() {
            let container = document.getElementById("cartItems");
            let total = 0;

            container.innerHTML = "";

            for (let id in cart) {
                let item = cart[id];
                let subtotal = item.price * item.qty;
                total += subtotal;

                let div = document.createElement("div");
                div.className = "cart-item";

                div.innerHTML = `
            <h4>${item.name}</h4>
            <p>&euro;${item.price.toFixed(2)}</p>
            <div class="cart-controls">
                <button onclick="changeQty('${id}', -1)">-</button>
                <span>${item.qty}</span>
                <button onclick="changeQty('${id}', 1)">+</button>
                <button onclick="removeItem('${id}')">X</button>
            </div>
            <p>Subtotaal: &euro;${subtotal.toFixed(2)}</p>
        `;

                container.appendChild(div);
            }

            document.getElementById("cartTotal").innerText = total.toFixed(2);
        }

        function changeQty(id, amount) {
            cart[id].qty += amount;

            if (cart[id].qty <= 0) {
                delete cart[id];
            }

            renderCart();
        }

        function removeItem(id) {
            delete cart[id];
            renderCart();
        }
    </script>
</body>

</html>

