<!DOCTYPE html>
<html>
<head>
	<title>Shopping Cart</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Use Bootstrap 5 CSS to match the rest of the site -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
	<link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet" />
<link rel="stylesheet" href="../Shop Homepage/css/styles.css" />
	<style>
		body {
			background: linear-gradient(135deg, #23272f 60%, #343a40 100%);
			font-family: 'Montserrat', sans-serif;
			color: white;
		}
		.shopping-cart {
			padding: 40px 0;
		}
		.block-heading h2 {
			color: white;
			text-shadow: 0 2px 8px #0008;
		}
		.product {
			background: #2c2f33;
			border-radius: 12px;
			box-shadow: 0 4px 24px rgba(0,0,0,0.12);
			margin-bottom: 20px;
			padding: 15px;
		}
		.product .image {
			border-radius: 12px;
			max-height: 150px;
			object-fit: contain;
		}
		.product-name a {
			color: #f8f9fa;
			font-weight: 600;
			text-decoration: none;
		}
		.product-name a:hover {
			color: #ffc107;
		}
		.product-info div {
			color: #ccc;
		}
		.quantity label {
			color: #ccc;
		}
		.price span {
			font-weight: 700;
			color: #ffc107;
		}
		.summary {
			background: #2c2f33;
			border-radius: 12px;
			box-shadow: 0 4px 24px rgba(0,0,0,0.12);
			padding: 30px;
			color: white;
		}
		.summary h3 {
			font-weight: 700;
			margin-bottom: 20px;
		}
		.summary-item {
			display: flex;
			justify-content: space-between;
			margin-bottom: 15px;
			font-size: 1.1rem;
		}
		.summary-item .text {
			color: #ccc;
		}
		.summary-item .price {
			color: #ffc107;
			font-weight: 700;
		}
		.btn-checkout {
			background-color: #ffc107;
			color: #2c2f33;
			font-weight: 700;
			border: none;
			width: 100%;
			padding: 12px;
			border-radius: 8px;
			transition: background-color 0.3s ease;
		}
		.btn-checkout:hover {
			background-color: #e0a800;
			color: #1c1e21;
		}
		.btn-remove {
			background-color: #dc3545;
			color: white;
			border: none;
			padding: 6px 12px;
			border-radius: 6px;
			font-weight: 600;
			cursor: pointer;
			transition: background-color 0.3s ease;
			margin-top: 10px;
		}
		.btn-remove:hover {
			background-color: #bb2d3b;
		}
        .payment-methods {
            margin-top: 20px;
            color: black;
        }
        .payment-methods h4 {
            color: black;
        }
        .payment-methods .form-check-label {
            color: black;
        }
        .btn-back-yellow {
            position: fixed;
            top: 20px;
            left: 20px;
            background-color: #ffc107;
            color: #2c2f33;
            font-weight: 700;
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 1050;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .btn-back-yellow:hover {
            background-color: #e0a800;
            color: #1c1e21;
            text-decoration: none;
        }
        .btn-back-yellow svg {
            width: 20px;
            height: 20px;
            fill: currentColor;
        }
	</style>
</head>
<body>


    
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid px-4 px-lg-5">
<a class="navbar-brand d-flex align-items-center" href="Projeto-Integrador-2-entrega-main\Materiais\Shop Homepage\index.php">
    <img src="../Shop Homepage/Logo-Site.png" alt="Logo" style="height:48px; margin-right: 16px;">
    <span class="fw-bold">MMORPG Item Shop</span>
</a>
            <form class="d-flex mx-auto position-relative" style="max-width:400px; width:100%;">
                <input class="form-control me-2" type="search" id="searchInput" placeholder="Buscar itens ou jogos..." autocomplete="off">
                <ul class="list-group position-absolute w-100" id="autocompleteList" style="top:100%; z-index:10;"></ul>
            </form>
            <div id="navbar-buttons" class="d-flex">
                <a href="#" class="btn btn-outline-warning me-2 d-none" id="cartBtn">Go to Cart</a>
                <a href="../perfil/index.php" class="btn btn-outline-primary me-2 d-none" id="profileBtn">Profile</a>
                <a href="../Login/Login.php" class="btn btn-signin me-2" id="signInBtn">Sign In</a>
                <a href="../Login/SignUp.php" class="btn btn-signup" id="signUpBtn">Sign Up</a>
            </div>
        </div>
    </nav>

	<main class="page">
	 	<section class="shopping-cart">
	 		<div class="container main-section-theme">

<a href="../../Shop Homepage/index.php" class="back-link" id="backToHomeBtn">
    &larr; Voltar para a página inicial
</a>

                <div class="block-heading text-center mb-4">
                  <h2>Carrinho</h2>
                </div>
                <div class="content">
	 				<div class="row">
	 					<div class="col-md-12 col-lg-8">
	 						<div class="items">
	 							<!-- Cart items will be dynamically inserted here -->
	 						</div>
			 			</div>
			 			<div class="col-md-12 col-lg-4">
			 				<div class="summary">
			 					<h3>Summary</h3>
			 					<div class="summary-item"><span class="text">Subtotal</span><span class="price" id="summary-subtotal">R$ 0.00</span></div>
			 					<div class="summary-item"><span class="text">Discount</span><span class="price" id="summary-discount">R$ 0.00</span></div>
			 					<div class="summary-item"><span class="text">Shipping</span><span class="price" id="summary-shipping">R$ 0.00</span></div>
			 					<div class="summary-item"><span class="text">Total</span><span class="price" id="summary-total">R$ 0.00</span></div>
			 					<button type="button" class="btn btn-checkout">Checkout</button>
                                <div class="payment-methods mt-4">
                                    <h4>Payment Methods</h4>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="paymentMethod" id="paypal" value="paypal">
                                        <label class="form-check-label" for="paypal">
                                            Paypal

                                    </div>
                                </div>
				 			</div>
			 			</div>
		 			</div> 
		 		</div>
	 		</div>
		</section>
	</main>
	<footer class="py-5 bg-dark">
        <div class="container text-white">
            <div class="row">
                <div class="col-md-8">
                    <p class="m-0">Contato: GTC@gmail.com</p>
                </div>
                <div class="col-md-4 text-end">
                    <button id="adminBtn" class="btn btn-warning d-none">Modo Admin</button>
                    <button id="addNewItemBtn" class="btn btn-primary d-none">Adicionar Novo</button>
                </div>
            </div>
            <p class="m-0 text-center">&copy; GTC 2025</p>
        </div>
    </footer>
    <script>
        // Add the search functionality
        document.addEventListener('DOMContentLoaded', () => {
            const games = [
                { name: 'AlbionOnline', display: 'Albion Online' },
                { name: 'FFXIV', display: 'Final Fantasy XIV' },
                { name: 'RunescapeOS', display: 'Runescape OS' },
                { name: 'WoW', display: 'World of Warcraft' },
                { name: 'RavenQuest', display: 'Raven Quest' }
            ];

            const searchInput = document.getElementById('searchInput');
            const autocompleteList = document.getElementById('autocompleteList');

            searchInput.addEventListener('input', () => {
                const query = searchInput.value.toLowerCase();
                autocompleteList.innerHTML = '';
                if (!query) {
                    return;
                }
                const filteredGames = games.filter(game => game.display.toLowerCase().includes(query));
                filteredGames.forEach(game => {
                    const li = document.createElement('li');
                    li.classList.add('list-group-item', 'list-group-item-action');
                    li.textContent = game.display;
                    li.style.cursor = 'pointer';
                    li.addEventListener('click', () => {
                        searchInput.value = game.display;
                        autocompleteList.innerHTML = '';
                        window.location.href = `../../Shop Item/store.php?jogo=${encodeURIComponent(game.name)}`;
                    });
                    autocompleteList.appendChild(li);
                });
            });

            // Close autocomplete when clicking outside
            document.addEventListener('click', (e) => {
                if (e.target !== searchInput) {
                    autocompleteList.innerHTML = '';
                }
            });
            

            
            // Cart functionality
            let cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
            const itemsContainer = document.querySelector('.items');
            const summarySubtotal = document.getElementById('summary-subtotal');
            const summaryDiscount = document.getElementById('summary-discount');
            const summaryShipping = document.getElementById('summary-shipping');
            const summaryTotal = document.getElementById('summary-total');

            function updateSummary() {
                let subtotal = 0;
                let discount = 0; // Placeholder for discount logic if needed
                let shipping = 0; // Placeholder for shipping logic if needed
                cartItems.forEach(ci => {
                    if (ci.action === 'buy') {
                        subtotal += ci.price * ci.quantity;
                    } else if (ci.action === 'sell') {
                        subtotal -= ci.price * ci.quantity;
                    }
                });
                summarySubtotal.textContent = `R$ ${subtotal.toFixed(2)}`;
                summaryDiscount.textContent = `R$ ${discount.toFixed(2)}`;
                summaryShipping.textContent = `R$ ${shipping.toFixed(2)}`;
                const total = subtotal - discount + shipping;
                summaryTotal.textContent = `R$ ${total.toFixed(2)}`;
            }

            function renderCart() {
                if (cartItems.length === 0) {
                    itemsContainer.innerHTML = '<p>No items in the cart.</p>';
                    summarySubtotal.textContent = 'R$ 0.00';
                    summaryDiscount.textContent = 'R$ 0.00';
                    summaryShipping.textContent = 'R$ 0.00';
                    summaryTotal.textContent = 'R$ 0.00';
                    return;
                }

                itemsContainer.innerHTML = '';
                cartItems.forEach((cartItem, index) => {
                    const productDiv = document.createElement('div');
                    productDiv.className = 'product';
                    productDiv.innerHTML = `
                        <div class="row">
                    <div class="col-md-3">
<img class="img-fluid mx-auto d-block image" src="${cartItem.img.startsWith('data:') ? cartItem.img : '../../Shop Item/' + cartItem.img}" alt="${cartItem.item}">
                            </div>
                            <div class="col-md-8">
                                <div class="info">
                                    <div class="row">
                                        <div class="col-md-5 product-name">
<div class="product-name">
    ${cartItem.item}
    <div class="product-info">
        <div>Action: <span class="value">${cartItem.action === 'buy' ? 'Comprar' : 'Vender'}</span></div>
    </div>
</div>
                                        </div>
                                        <div class="col-md-4 quantity">
                                            <label for="quantity-${index}">Quantity:</label>
                                            <input id="quantity-${index}" type="number" value="${cartItem.quantity}" class="form-control quantity-input" min="1">
                                        </div>
                                        <div class="col-md-3 price">
                                            <span>R$ ${(cartItem.price * cartItem.quantity).toFixed(2)}</span>
                                        </div>
                                    </div>
                                    <button class="btn-remove" data-index="${index}">Remove</button>
                                </div>
                            </div>
                        </div>
                    `;
                    itemsContainer.appendChild(productDiv);

                    // Quantity change event
                    const quantityInput = productDiv.querySelector(`#quantity-${index}`);
                    quantityInput.addEventListener('input', () => {
                        const qty = parseInt(quantityInput.value) || 1;
                        cartItems[index].quantity = qty;
                        localStorage.setItem('cartItems', JSON.stringify(cartItems));
                        renderCart();
                    });

                    // Remove button event
                    const removeButton = productDiv.querySelector('.btn-remove');
                    removeButton.addEventListener('click', () => {
                        cartItems.splice(index, 1);
                        localStorage.setItem('cartItems', JSON.stringify(cartItems));
                        renderCart();
                    });
                });

                updateSummary();
            }

            renderCart();
        });
    </script>
</body>
</html>
