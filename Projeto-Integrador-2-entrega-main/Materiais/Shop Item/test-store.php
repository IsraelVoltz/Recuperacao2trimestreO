<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Test Store - MMORPG Item Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #23272f 60%, #343a40 100%);
            color: #fff;
        }
        .item-card {
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.10);
            background-color: #2c2f38;
            color: #fff;
        }
        .img-fluid {
            max-height: 200px;
            object-fit: contain;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1>Test Items</h1>
        <div id="items-container" class="row g-4">
            <!-- Items will be dynamically inserted here -->
        </div>
    </div>

    <script>
        console.log('=== TEST INICIADO ===');
        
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

        console.log('defaultStoreData:', defaultStoreData);

        const container = document.getElementById('items-container');
        const game = 'RavenQuest';
        const items = defaultStoreData[game];

        console.log('Renderizando jogo:', game);
        console.log('Itens:', items);

        if (!items || items.length === 0) {
            container.innerHTML = '<p>Nenhum item encontrado</p>';
            return;
        }

        items.forEach(item => {
            console.log('Renderizando item:', item.name, 'Imagem:', item.img);
            
            const col = document.createElement('div');
            col.className = 'col-12 col-md-6 col-lg-4';

            const card = document.createElement('div');
            card.className = 'item-card p-3';

            const img = document.createElement('img');
            img.src = item.img;
            img.alt = item.name;
            img.className = 'img-fluid mb-3';
            img.style.borderRadius = '12px';
            img.onerror = () => {
                console.error('Erro ao carregar imagem:', item.img);
                img.src = 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="200" height="150"%3E%3Crect fill="%23ddd" width="200" height="150"/%3E%3C/svg%3E';
            };

            const name = document.createElement('h5');
            name.textContent = item.name;
            name.className = 'mb-2';

            const priceBuy = document.createElement('p');
            priceBuy.innerHTML = '<strong>Preço para comprar:</strong> R$ ' + item.priceBuy.toFixed(2);

            const priceSell = document.createElement('p');
            priceSell.innerHTML = '<strong>Preço para vender:</strong> R$ ' + item.priceSell.toFixed(2);

            card.appendChild(img);
            card.appendChild(name);
            card.appendChild(priceBuy);
            card.appendChild(priceSell);
            col.appendChild(card);
            container.appendChild(col);
        });

        console.log('=== TESTE CONCLUÍDO ===');
    </script>
</body>
</html>
