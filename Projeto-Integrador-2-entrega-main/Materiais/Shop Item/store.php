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
        console.log('=== INICIANDO CARREGAMENTO DA LOJA ===');
        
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

        console.log('defaultStoreData carregado:', defaultStoreData);

        // Load storeData from localStorage or initialize with default
        let storeData = JSON.parse(localStorage.getItem('storeData'));
        console.log('storeData do localStorage:', storeData);
        
        // Se não houver storeData no localStorage, sempre usar defaultStoreData
        if (!storeData || typeof storeData !== 'object' || storeData === null) {
            console.log('Inicializando com defaultStoreData (localStorage vazio)');
            storeData = JSON.parse(JSON.stringify(defaultStoreData)); // Deep copy
        } else {
            // Verificar se tem todos os jogos
            let needsUpdate = false;
            for (const game in defaultStoreData) {
                if (!storeData[game] || !Array.isArray(storeData[game]) || storeData[game].length === 0) {
                    console.log('Adicionando jogo faltante:', game);
                    storeData[game] = JSON.parse(JSON.stringify(defaultStoreData[game]));
                    needsUpdate = true;
                }
            }
            if (needsUpdate) {
                console.log('Dados atualizados com jogos faltantes');
            }
        }
        
        // Sempre salvar storeData no localStorage
        localStorage.setItem('storeData', JSON.stringify(storeData));
        console.log('storeData final:', storeData);

        // Get "jogo" parameter from URL
        function getJogoParam() {
            const params = new URLSearchParams(window.location.search);
            return params.get('jogo');
        }

        // Render items for the selected game
        function renderItems(game) {
            const container = document.getElementById('items-container');
            const orderInfo = document.getElementById('order-info');
            container.innerHTML = '<p>Carregando produtos...</p>';
            orderInfo.textContent = '';

            if (!game) {
                container.innerHTML = '<p>Nenhum jogo selecionado ou jogo inválido.</p>';
                return;
            }

            console.log('=== RENDERIZANDO LOJA PARA:', game, '===');

            document.getElementById('store-title').textContent = `Itens disponíveis para ${game}`;

            // Buscar produtos do banco de dados
            console.log('Buscando produtos do banco para:', game);
            fetch(`get-products.php?game=${encodeURIComponent(game)}`)
                .then(response => response.json())
                .then(data => {
                    console.log('Resposta do banco:', data);
                    let allProducts = [];
                    
                    // Adicionar produtos do banco de dados
                    if (data.success && data.products && data.products.length > 0) {
                        console.log('Produtos do banco encontrados:', data.products.length);
                        allProducts = allProducts.concat(data.products);
                    } else {
                        console.log('Nenhum produto no banco');
                    }
                    
                    // Adicionar produtos do localStorage/padrão
                    const localProducts = storeData[game] || [];
                    if (localProducts && localProducts.length > 0) {
                        console.log('Produtos do localStorage:', localProducts.length);
                        allProducts = allProducts.concat(localProducts);
                    }
                    
                    console.log('Total de produtos a renderizar:', allProducts.length);
                    
                    if (allProducts.length > 0) {
                        renderItemsFromData(container, allProducts, game);
                    } else {
                        container.innerHTML = '<p>Nenhum item disponível para este jogo.</p>';
                    }
                })
                .catch(error => {
                    console.error('Erro ao buscar produtos do banco:', error);
                    // Fallback para apenas localStorage
                    const localProducts = storeData[game] || [];
                    if (localProducts && localProducts.length > 0) {
                        console.log('Usando fallback - apenas localStorage');
                        renderItemsFromData(container, localProducts, game);
                    } else {
                        container.innerHTML = '<p>Nenhum item disponível para este jogo.</p>';
                    }
                });
        }

        function renderItemsFromData(container, items, game) {
            console.log('Renderizando itens para', game, ':', items.length, 'itens');
            console.log('Dados dos itens:', items);
            
            // Filtrar itens que têm imagem válida
            const validItems = items.filter(item => {
                const hasImg = item.img && item.img.trim() !== '';
                if (!hasImg) {
                    console.log('Filtrando item sem imagem:', item.name);
                }
                return hasImg;
            });
            
            console.log('Itens válidos após filtro:', validItems.length);
            
            if (validItems.length === 0) {
                container.innerHTML = '<p>Nenhum item com imagem disponível</p>';
                return;
            }
            
            validItems.forEach(item => {
                console.log('Renderizando item:', item.name, 'Imagem:', item.img);
                
                // Se a imagem estiver vazia, tentar usar o defaultStoreData
                let imgSrc = item.img;
                if (!imgSrc && defaultStoreData[game]) {
                    const defaultItem = defaultStoreData[game].find(i => i.name === item.name);
                    if (defaultItem && defaultItem.img) {
                        imgSrc = defaultItem.img;
                        console.log('Usando imagem do defaultStoreData:', imgSrc);
                    }
                }
                
                const col = document.createElement('div');
                col.className = 'col-12 col-md-6 col-lg-4';

                const card = document.createElement('div');
                card.className = 'item-card p-3 h-100 d-flex flex-column';

                const img = document.createElement('img');
                img.src = imgSrc || 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="200" height="150"%3E%3Crect fill="%23ddd" width="200" height="150"/%3E%3C/svg%3E';
                img.alt = item.name;
                img.className = 'img-fluid mb-3';
                img.style.borderRadius = '12px';
                img.style.minHeight = '150px';
                img.onerror = () => {
                    console.error('Erro ao carregar imagem:', imgSrc);
                    img.src = 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="200" height="150"%3E%3Crect fill="%23ddd" width="200" height="150"/%3E%3Ctext x="50%25" y="50%25" text-anchor="middle" dy=".3em" fill="%23999" font-family="sans-serif" font-size="14"%3EImagem não encontrada%3C/text%3E%3C/svg%3E';
                };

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
