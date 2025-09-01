<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Método de Pagamento - MMORPG Item Shop</title>
    <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="../assets/css/style.css" rel="stylesheet" />
</head>
<body>
    <main class="page py-5">
        <div class="container">
            <h2 class="mb-4">Método de Pagamento</h2>
            <div class="card mb-4">
                <div class="card-body">
                    <h5>Informações da Compra</h5>
                    <p>Itens: Nome do Item (Qtd: 2)</p>
                    <p>Valor Total: $40.00</p>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-body">
                    <h5>Escolha o método de pagamento</h5>
                    <select class="form-select mb-3">
                        <option>Cartão de Crédito</option>
                        <option>Pix</option>
                        <option>PayPal</option>
                    </select>
                    <button class="btn btn-success w-100" onclick="window.location.href='confirmacao.php'">Finalizar Compra</button>
                </div>
            </div>
        </div>
    </main>
    <footer class="py-5 bg-dark">
        <div class="container"><p class="m-0 text-center text-white">&copy; MMORPG Item Shop 2025</p></div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
