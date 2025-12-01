<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Create New Product - MMORPG Item Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #23272f 60%, #343a40 100%);
            color: white;
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .create-product-container {
            background: #2c2f38;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.12);
            padding: 30px;
            width: 100%;
            max-width: 500px;
        }
        h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #ffc107;
        }
        label {
            color: #ccc;
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #555;
            background-color: #1e2127;
            color: #eee;
        }
        .form-control:focus {
            background-color: #2c2f38;
            border-color: #ffc107;
            color: #fff;
            box-shadow: 0 0 5px #ffc107;
        }
        .btn-submit {
            background-color: #ffc107;
            color: #2c2f33;
            border: none;
            width: 100%;
            padding: 10px;
            font-weight: bold;
            border-radius: 8px;
            margin-top: 15px;
            transition: background-color 0.3s ease;
        }
        .btn-submit:hover {
            background-color: #e0a800;
            color: #1c1e21;
        }
        .preview-image {
            display: block;
            max-width: 100%;
            max-height: 200px;
            margin-bottom: 15px;
            border-radius: 12px;
            object-fit: contain;
        }
        a.back-link {
            color: #ffc107;
            text-decoration: underline;
            display: inline-block;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="create-product-container">
        <a href="store.php" class="back-link">&larr; Back to Store</a>
        <h2>Create New Product</h2>
        <form id="createProductForm">
            <div class="mb-3">
                <label for="productName" class="form-label">Product Name</label>
                <input type="text" id="productName" class="form-control" required />
            </div>
            <div class="mb-3">
                <label for="productPriceBuy" class="form-label">Price to Buy (R$)</label>
                <input type="number" id="productPriceBuy" class="form-control" step="0.01" min="0" required />
            </div>
            <div class="mb-3">
                <label for="productPriceSell" class="form-label">Price to Sell (R$) - 30% of Buy Price</label>
                <input type="number" id="productPriceSell" class="form-control" step="0.01" min="0" readonly />
            </div>
            <div class="mb-3">
                <label for="productImage" class="form-label">Product Image</label>
                <input type="file" id="productImage" class="form-control" accept="image/*" required />
                <img id="imagePreview" class="preview-image" src="" alt="Image Preview" style="display:none;" />
            </div>
            <button type="submit" class="btn-submit">Add Product</button>
        </form>
    </div>

    <script>
        const productPriceBuy = document.getElementById('productPriceBuy');
        const productPriceSell = document.getElementById('productPriceSell');
        const productImage = document.getElementById('productImage');
        const imagePreview = document.getElementById('imagePreview');
        const createProductForm = document.getElementById('createProductForm');

        // Update sell price as 30% of buy price
        productPriceBuy.addEventListener('input', () => {
            const buyPrice = parseFloat(productPriceBuy.value);
            if (!isNaN(buyPrice)) {
                productPriceSell.value = (buyPrice * 0.3).toFixed(2);
            } else {
                productPriceSell.value = '';
            }
        });

        // Preview image on file select
        productImage.addEventListener('change', () => {
            const file = productImage.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                imagePreview.src = '';
                imagePreview.style.display = 'none';
            }
        });

        createProductForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const name = document.getElementById('productName').value.trim();
            const priceBuy = parseFloat(productPriceBuy.value);
            const priceSell = parseFloat(productPriceSell.value);
            const imgSrc = imagePreview.src;

            if (!name || isNaN(priceBuy) || isNaN(priceSell) || !imgSrc) {
                alert('Please fill all fields and select an image.');
                return;
            }

            // Get current game from URL param
            const params = new URLSearchParams(window.location.search);
            const game = params.get('jogo');
            if (!game) {
                alert('Game not specified.');
                return;
            }

            // Get logged in user
            const loggedInUser = localStorage.getItem('loggedInUser');
            if (!loggedInUser) {
                alert('You must be logged in as admin.');
                return;
            }

            // Send to backend
            const formData = new FormData();
            formData.append('name', name);
            formData.append('priceBuy', priceBuy);
            formData.append('priceSell', priceSell);
            formData.append('game', game);
            formData.append('image', imgSrc);
            formData.append('loggedInUser', loggedInUser);

            fetch('save-product.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Product added to database successfully!');
                    window.location.href = `store.php?jogo=${encodeURIComponent(game)}`;
                } else {
                    alert('Error: ' + (data.error || 'Failed to save product'));
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                alert('Error saving product: ' + error.message);
            });
        });
    </script>
</body>
</html>
