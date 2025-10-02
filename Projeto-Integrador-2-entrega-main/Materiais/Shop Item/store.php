<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Store Items - MMORPG Item Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../assets/css/common.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #23272f 60%, #343a40 100%);
            color: #fff;
        }
        .main-section-theme {
            background: linear-gradient(135deg, #23272f 60%, #343a40 100%);
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.12);
            padding: 20px;
            margin-top: 20px;
        }
        .item-card {
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.10);
            background-color: #2c2f38;
            color: #fff;
            transition: transform 0.2s ease;
        }
        .item-card:hover {
            transform: scale(1.03);
        }
        .btn-buy {
            background-color: #28a745;
            color: white;
        }
        .btn-sell {
            background-color: #dc3545;
            color: white;
        }
        .order-info {
            margin-top: 15px;
            font-weight: bold;
        }
        .quantity-input {
            width: 60px;
            text-align: center;
        }
        a.back-link {
            color: #ffd700;
            text-decoration: underline;
            margin-bottom: 15px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <?php include '../components/header.php'; ?>
    <div class="container main-section-theme">
        <a href="../Shop Homepage/index.php" class="back-link">&larr; Voltar para a página inicial</a>
        <h1 id="store-title" class="mb-4">Itens da Loja</h1>
        <div id="items-container" class="row g-4">
            <!-- Items will be dynamically inserted here -->
        </div>
        <div id="order-info" class="order-info"></div>
    </div>
    <?php include '../components/footer.php'; ?>
    <script src="../assets/js/common.js"></script>
    <script>
        // Default store data
        const defaultStoreData = {
            'AlbionOnline': [
                { id: 'silver', name: 'Albion Online Silver', priceBuy: 2.00, priceSell: 0.60, img: 'Imagens_Itens/AlbionOnline_silver.webp' },
            ],
            'FFXIV': [
                { id: 'gil', name: 'FFXIV Gil', priceBuy: 18.00, priceSell: 5.40, img: 'Imagens_Itens/FFXIV-gil.webp' },
            ],
            'RunescapeOS': [
                { id: 'gold', name: 'Runescape OS Gold', priceBuy: 25.00, priceSell: 7.50, img: 'Imagens_Itens/RunescapeOS_gold.webp' }
            ],
            'WoW': [
                { id: 'gold', name: 'WoW Gold', priceBuy: 40.00, priceSell: 12.00, img: 'Imagens_Itens/WoW-gold.webp' }
            ],
            'RavenQuest': [
                { id: 'silver', name: 'Raven Quest Silver', priceBuy: 30.00, priceSell: 9.00, img: 'Imagens_Itens/Ravenquest_silver.jpeg' }
            ]
        };

        // Load storeData from localStorage or initialize with default and save
        let storeData = JSON.parse(localStorage.getItem('storeData'));
        if (!storeData || typeof storeData !== 'object' || storeData === null || Object.keys(storeData).length === 0) {
            storeData = { ...defaultStoreData };
        } else {
            // Ensure original items are present if arrays are empty
            for (const game in defaultStoreData) {
                if (!storeData[game] || storeData[game].length === 0) {
                    storeData[game] = [...defaultStoreData[game]];
                }
            }
        }
        localStorage.setItem('storeData', JSON.stringify(storeData));

        // Get "jogo" parameter from URL
        function getJogoParam() {
            const params = new URLSearchParams(window.location.search);
            return params.get('jogo');
        }

        // Render items for the selected game
        function renderItems(game) {
            const container = document.getElementById('items-container');
            const orderInfo = document.getElementById('order-info');
            container.innerHTML = '';
            orderInfo.textContent = '';

            if (!game || !storeData[game]) {
                container.innerHTML = '<p>Nenhum jogo selecionado ou jogo inválido.</p>';
                return;
            }

            document.getElementById('store-title').textContent = `Itens disponíveis para ${game}`;

            storeData[game].forEach(item => {
                const col = document.createElement('div');
                col.className = 'col-12 col-md-6 col-lg-4';

                const card = document.createElement('div');
                card.className = 'item-card p-3 h-100 d-flex flex-column';

                const img = document.createElement('img');
                img.src = item.img;
                img.alt = item.name;
                img.className = 'img-fluid mb-3';
                img.style.borderRadius = '12px';

                const name = document.createElement('h5');
                name.textContent = item.name;
                name.className = 'mb-2';

                const priceBuy = document.createElement('p');
                priceBuy.innerHTML = `<strong>Preço para comprar:</strong> R$ ${item.priceBuy.toFixed(2)}`;
                priceBuy.className = 'mb-1';

                const priceSell = document.createElement('p');
                priceSell.innerHTML = `<strong>Preço para vender:</strong> R$ ${item.priceSell.toFixed(2)}`;
                priceSell.className = 'mb-3';

                const quantityLabel = document.createElement('label');
                quantityLabel.textContent = 'Quantidade: ';
                quantityLabel.phpFor = `quantity-${item.id}`;

                const quantityInput = document.createElement('input');
                quantityInput.type = 'number';
                quantityInput.min = '1';
                quantityInput.value = '1';
                quantityInput.id = `quantity-${item.id}`;
                quantityInput.className = 'quantity-input me-2';

                const btnBuy = document.createElement('button');
                btnBuy.textContent = 'Comprar';
                btnBuy.className = 'btn btn-buy me-2';
                btnBuy.onclick = () => {
                    const qty = parseInt(quantityInput.value) || 1;
                    const loggedInUser = localStorage.getItem('loggedInUser');
                    if (!loggedInUser) {
                        alert('Please log in to proceed to the cart.');
                        window.location.href = '../Login/Login.php';
                        return;
                    }
                    const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
                    const existingIndex = cartItems.findIndex(ci => ci.item === item.name && ci.action === 'buy');
                    if (existingIndex >= 0) {
                        cartItems[existingIndex].quantity += qty;
                    } else {
                        cartItems.push({
                            action: 'buy',
                            item: item.name,
                            quantity: qty,
                            price: item.priceBuy,
                            img: item.img
                        });
                    }
                    localStorage.setItem('cartItems', JSON.stringify(cartItems));
                    if (confirm('Item added to cart. Do you want to go to the cart? Click Cancel to continue shopping.')) {
                        window.location.href = '../Carrinho/shopping-cart/index.php';
                    }
                };

                const btnSell = document.createElement('button');
                btnSell.textContent = 'Vender';
                btnSell.className = 'btn btn-sell';
                btnSell.onclick = () => {
                    const qty = parseInt(quantityInput.value) || 1;
                    const loggedInUser = localStorage.getItem('loggedInUser');
                    if (!loggedInUser) {
                        alert('Please log in to proceed to the cart.');
                        window.location.href = '../Login/Login.php';
                        return;
                    }
                    const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
                    const existingIndex = cartItems.findIndex(ci => ci.item === item.name && ci.action === 'sell');
                    if (existingIndex >= 0) {
                        cartItems[existingIndex].quantity += qty;
                    } else {
                        cartItems.push({
                            action: 'sell',
                            item: item.name,
                            quantity: qty,
                            price: item.priceSell,
                            img: item.img
                        });
                    }
                    localStorage.setItem('cartItems', JSON.stringify(cartItems));
                    if (confirm('Item added to cart. Do you want to go to the cart? Click Cancel to continue shopping.')) {
                        window.location.href = '../Carrinho/shopping-cart/index.php';
                    }
                };

                const actionDiv = document.createElement('div');
                actionDiv.className = 'mt-auto d-flex align-items-center';
                actionDiv.appendChild(quantityLabel);
                actionDiv.appendChild(quantityInput);
                actionDiv.appendChild(btnBuy);
                actionDiv.appendChild(btnSell);

                card.appendChild(img);
                card.appendChild(name);
                card.appendChild(priceBuy);
                card.appendChild(priceSell);
                card.appendChild(actionDiv);

                col.appendChild(card);
                container.appendChild(col);
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            const jogo = getJogoParam();
            renderItems(jogo);
        });
    </script>
</body>
</html>
