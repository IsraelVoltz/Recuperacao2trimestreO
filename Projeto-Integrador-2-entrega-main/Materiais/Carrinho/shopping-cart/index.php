<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<title>Shopping Cart</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Use Bootstrap 5 CSS to match the rest of the site -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
	<link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet" />
<link rel="stylesheet" href="../../Shop Homepage/css/styles.css" />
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
			margin-bottom: 10px;
		}
		.btn-checkout:hover {
			background-color: #e0a800;
			color: #1c1e21;
		}
		.btn-discord {
			background-color: #7289da;
			color: white;
			font-weight: 700;
			border: none;
			width: 100%;
			padding: 12px;
			border-radius: 8px;
			transition: background-color 0.3s ease;
		}
		.btn-discord:hover {
			background-color: #677bc4;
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
		}
		.btn-remove:hover {
			background-color: #c82333;
		}
		.empty-state {
			text-align: center;
			padding: 60px 20px;
		}
		.empty-state h2 {
			color: #ccc;
			margin-bottom: 20px;
		}
		.empty-state p {
			color: #999;
			margin-bottom: 30px;
		}
		.empty-state a {
			background-color: #ffc107;
			color: #2c2f33;
			padding: 10px 30px;
			border-radius: 8px;
			text-decoration: none;
			font-weight: 700;
			display: inline-block;
		}
	</style>
</head>
<body>
	<!-- Include header component -->
	<?php include '../../components/header.php'; ?>
	
	<div class="container">
		<div class="shopping-cart">
			<div class="row">
				<div class="col-md-8">
					<div class="block-heading">
						<h2>Shopping Cart</h2>
					</div>
					<div id="itemsContainer"></div>
				</div>
				<div class="col-md-4">
					<div class="summary">
						<h3>Order Summary</h3>
						<div class="summary-item">
							<span class="text">Subtotal:</span>
							<span class="price" id="summarySubtotal">R$ 0.00</span>
						</div>
						<div class="summary-item">
							<span class="text">Discount:</span>
							<span class="price" id="summaryDiscount">R$ 0.00</span>
						</div>
						<div class="summary-item">
							<span class="text">Shipping:</span>
							<span class="price" id="summaryShipping">R$ 0.00</span>
						</div>
						<div class="summary-item">
							<span class="text"><strong>Total:</strong></span>
							<span class="price" id="summaryTotal"><strong>R$ 0.00</strong></span>
						</div>
						<hr>
						<form id="checkoutForm" method="POST" action="../../MetodoPagamento/index.php">
							<input type="hidden" id="cart_total" name="cart_total" value="0">
							<button type="button" class="btn btn-checkout" id="checkoutBtn">Proceed to Checkout</button>
						</form>
						<button type="button" class="btn btn-discord" id="discordBtn">Join Our Discord</button>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Include footer component -->
	<?php include '../../components/footer.php'; ?>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
	<script src="../../assets/js/common.js"></script>
	<script>
		// Global variables
		let cartItems = [];
		const itemsContainer = document.getElementById('itemsContainer');
		const summarySubtotal = document.getElementById('summarySubtotal');
		const summaryTotal = document.getElementById('summaryTotal');
		const summaryDiscount = document.getElementById('summaryDiscount');
		const summaryShipping = document.getElementById('summaryShipping');
		const checkoutBtn = document.getElementById('checkoutBtn');
		const checkoutForm = document.getElementById('checkoutForm');
		const cartTotalInput = document.getElementById('cart_total');
		const discordBtn = document.getElementById('discordBtn');

		// Function to open Discord
		function abrirDiscord() {
			const discordLink = 'https://discord.gg/6SGQ5yQ2MJ';
			window.open(discordLink, '_blank');
		}

		// Discord button event listener
		if (discordBtn) {
			discordBtn.addEventListener('click', abrirDiscord);
		}

		// Checkout handler
		checkoutBtn.addEventListener('click', () => {
			const totalText = summaryTotal.textContent.replace('R$ ', '').replace(',', '.');
			const total = parseFloat(totalText);
			
			if (total <= 0) {
				alert('Seu carrinho está vazio!');
				return;
			}
			
			cartTotalInput.value = total;
			checkoutForm.submit();
		});

		// Update summary
		function updateSummary() {
			let subtotal = 0;
			
			cartItems.forEach(item => {
				const itemTotal = parseFloat(item.price) * parseInt(item.quantity);
				subtotal += itemTotal;
			});

			const discount = 0;
			const shipping = 0;
			const total = subtotal - discount + shipping;

			summarySubtotal.textContent = 'R$ ' + subtotal.toFixed(2);
			summaryDiscount.textContent = 'R$ ' + discount.toFixed(2);
			summaryShipping.textContent = 'R$ ' + shipping.toFixed(2);
			summaryTotal.textContent = 'R$ ' + total.toFixed(2);
		}

		// Render cart
		function renderCart() {
			try {
				const storedCart = localStorage.getItem('cartItems');
				cartItems = storedCart ? JSON.parse(storedCart) : [];

				if (cartItems.length === 0) {
					itemsContainer.innerHTML = `
						<div class="empty-state">
							<h2>Your cart is empty</h2>
							<p>Add some items to get started!</p>
							<a href="../../Shop Homepage/index.php">Continue Shopping</a>
						</div>
					`;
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
											<span>R$ ${(parseFloat(cartItem.price) * parseInt(cartItem.quantity)).toFixed(2)}</span>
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
			} catch (error) {
				console.error('Erro ao renderizar carrinho:', error);
			}
		}

		// Load cart on page load
		document.addEventListener('DOMContentLoaded', () => {
			renderCart();
		});
	</script>
</body>
</html>
