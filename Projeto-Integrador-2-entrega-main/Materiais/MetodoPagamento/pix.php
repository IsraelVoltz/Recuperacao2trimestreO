<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: ../Login/Login.php');
    exit;
}

$cart_total = $_SESSION['cart_total'] ?? 0;

if ($cart_total <= 0) {
    header('Location: ../Carrinho/shopping-cart/index.php');
    exit;
}

// Conectar ao banco de dados
try {
    $db = new PDO("mysql:host=localhost;dbname=mmorpg_shop;charset=utf8mb4", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log("Erro conexão DB: " . $e->getMessage());
    die("Erro de conexão com banco de dados");
}

$user_id = $_SESSION['user']['id'];
$order_id = "ORD" . time() . rand(1000, 9999);

// Criar registro de pedido PIX
try {
    $stmt = $db->prepare("
        INSERT INTO pix_orders (user_id, order_id, amount, status, created_at)
        VALUES (:user_id, :order_id, :amount, 'pending', NOW())
    ");
    
    $stmt->execute([
        ':user_id' => $user_id,
        ':order_id' => $order_id,
        ':amount' => $cart_total
    ]);
} catch (Exception $e) {
    error_log("Erro ao criar pedido: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Pagamento PIX - MMORPG Item Shop</title>
    <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../assets/css/style.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #23272f 60%, #343a40 100%);
            font-family: 'Montserrat', sans-serif;
            color: white;
        }
        .pix-container {
            max-width: 600px;
            margin: 60px auto;
            padding: 40px;
            background: #2c2f33;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.12);
        }
        .pix-container h2 {
            color: #ffc107;
            margin-bottom: 30px;
            text-align: center;
        }
        .qr-code-section {
            text-align: center;
            padding: 20px;
            background: #1e2225;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .qr-code-section img {
            max-width: 300px;
            height: auto;
        }
        .amount-display {
            background: #1e2225;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
            font-size: 1.5rem;
            color: #ffc107;
            font-weight: 700;
        }
        .pix-key {
            background: #1e2225;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            word-break: break-all;
            color: #ccc;
        }
        .btn-confirm {
            background-color: #28a745;
            color: white;
            font-weight: 700;
            border: none;
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }
        .btn-confirm:hover {
            background-color: #218838;
        }
        .status-message {
            text-align: center;
            color: #ffc107;
            margin-top: 20px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <?php include '../components/header.php'; ?>

    <main class="page py-5">
        <div class="pix-container">
            <h2>Pagamento via PIX</h2>
            
            <div class="amount-display">
                Valor: R$ <?php echo number_format($cart_total, 2, ',', '.'); ?>
            </div>

            <div class="qr-code-section">
                <h5 style="color: #ffc107; margin-bottom: 15px;">Escaneie o QR Code</h5>
                <img id="qrCode" src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=<?php echo urlencode("00020126580014br.gov.bcb.pix"); ?>" alt="QR Code PIX" />
            </div>

            <div style="background: #1e2225; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                <p style="color: #ccc; margin: 0 0 10px 0;">ID do Pedido:</p>
                <p style="color: #ffc107; font-weight: 700; margin: 0; word-break: break-all;"><?php echo $order_id; ?></p>
            </div>

            <button type="button" class="btn btn-confirm" id="confirmBtn">Confirmar Pagamento</button>
            
            <div class="status-message">
                <p id="statusText">Aguardando confirmação do pagamento...</p>
            </div>

            <div style="text-align: center; margin-top: 20px;">
                <a href="../Carrinho/shopping-cart/index.php" style="color: #ffc107; text-decoration: none;">← Voltar para carrinho</a>
            </div>
        </div>
    </main>

    <?php include '../components/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const AMOUNT = <?php echo $cart_total; ?>;
        const ORDER_ID = "<?php echo $order_id; ?>";
        
        // Confirmação manual de pagamento
        document.getElementById('confirmBtn').addEventListener('click', () => {
            // Simular confirmação - em produção, isso seria via webhook do banco
            window.location.href = 'confirmacao.php';
        });

        // Polling para verificar pagamento (opcional)
        let checkCount = 0;
        const maxChecks = 60; // 60 segundos de polling
        
        function checkPaymentStatus() {
            if (checkCount >= maxChecks) {
                console.log('Tempo limite de polling atingido');
                return;
            }
            
            checkCount++;
            
            // Aqui você poderia fazer uma chamada AJAX para verificar o status
            // fetch('check_payment.php?order_id=' + ORDER_ID)
        }
        
        // Começar polling a cada segundo
        // setInterval(checkPaymentStatus, 1000);
    </script>
</body>
</html>
