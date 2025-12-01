<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: ../Login/Login.php');
    exit;
}

$cart_total = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_total'])) {
    $cart_total = floatval($_POST['cart_total']);
    $_SESSION['cart_total'] = $cart_total;
}

// If no POST data, check session
if ($cart_total <= 0 && isset($_SESSION['cart_total'])) {
    $cart_total = $_SESSION['cart_total'];
}

// Validate cart total
if ($cart_total <= 0) {
    header('Location: ../Carrinho/shopping-cart/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Método de Pagamento - MMORPG Item Shop</title>
    <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../assets/css/style.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #23272f 60%, #343a40 100%);
            font-family: 'Montserrat', sans-serif;
            color: white;
        }
        .payment-container {
            max-width: 600px;
            margin: 60px auto;
            padding: 40px;
            background: #2c2f33;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.12);
        }
        .payment-container h2 {
            color: #ffc107;
            margin-bottom: 30px;
            text-align: center;
        }
        .payment-option {
            background: #1e2225;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            border: 2px solid transparent;
        }
        .payment-option:hover {
            background: #23272f;
            border-color: #ffc107;
        }
        .payment-option input[type="radio"] {
            margin-right: 15px;
        }
        .payment-option label {
            cursor: pointer;
            margin: 0;
        }
        .btn-submit {
            background-color: #ffc107;
            color: #2c2f33;
            font-weight: 700;
            border: none;
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            transition: background-color 0.3s ease;
            margin-top: 20px;
        }
        .btn-submit:hover {
            background-color: #e0a800;
            color: #1c1e21;
        }
        .price-display {
            background: #1e2225;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
            font-size: 1.3rem;
            color: #ffc107;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <?php include '../components/header.php'; ?>

    <main class="page py-5">
        <div class="payment-container">
            <h2>Selecione o Método de Pagamento</h2>
            
            <div class="price-display">
                Total: R$ <?php echo number_format($cart_total, 2, ',', '.'); ?>
            </div>

            <form id="paymentForm" method="POST" action="pix.php">
                <input type="hidden" name="cart_total" value="<?php echo $cart_total; ?>">

                <div class="payment-option">
                    <input type="radio" id="pix" name="payment_method" value="pix" checked>
                    <label for="pix">
                        <strong>Pix</strong>
                        <p style="margin: 5px 0 0 0; color: #999; font-size: 0.9rem;">Transferência instantânea</p>
                    </label>
                </div>

                <div class="payment-option" style="opacity: 0.5; pointer-events: none;">
                    <input type="radio" id="creditcard" name="payment_method" value="creditcard" disabled>
                    <label for="creditcard">
                        <strong>Cartão de Crédito</strong>
                        <p style="margin: 5px 0 0 0; color: #999; font-size: 0.9rem;">Em desenvolvimento</p>
                    </label>
                </div>

                <button type="submit" class="btn btn-submit">Continuar</button>
            </form>

            <div style="text-align: center; margin-top: 20px;">
                <a href="../Carrinho/shopping-cart/index.php" style="color: #ffc107; text-decoration: none;">← Voltar para o carrinho</a>
            </div>
        </div>
    </main>

    <?php include '../components/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
