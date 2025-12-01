<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: ../Login/Login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Compra Realizada - MMORPG Item Shop</title>
    <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../assets/css/style.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #23272f 60%, #343a40 100%);
            font-family: 'Montserrat', sans-serif;
            color: white;
        }
        .confirmation-container {
            max-width: 600px;
            margin: 60px auto;
            padding: 40px;
            background: #2c2f33;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.12);
            text-align: center;
        }
        .confirmation-container h2 {
            color: #28a745;
            margin-bottom: 20px;
            font-weight: 700;
        }
        .confirmation-container p {
            color: #ccc;
            margin-bottom: 10px;
        }
        .confirmation-icon {
            font-size: 4rem;
            color: #28a745;
            margin-bottom: 20px;
        }
        .btn-home {
            background-color: #ffc107;
            color: #2c2f33;
            font-weight: 700;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            transition: background-color 0.3s ease;
            margin-top: 20px;
            display: inline-block;
            text-decoration: none;
        }
        .btn-home:hover {
            background-color: #e0a800;
            color: #1c1e21;
        }
    </style>
</head>
<body>
    <?php include '../components/header.php'; ?>

    <main class="page py-5">
        <div class="confirmation-container">
            <div class="confirmation-icon">✓</div>
            <h2>Compra Realizada com Sucesso!</h2>
            <p>Sua compra foi processada e os itens foram adicionados à sua conta.</p>
            <p>Obrigado por utilizar a <strong>MMORPG Item Shop</strong>!</p>
            
            <a href="../Shop Homepage/index.php" class="btn btn-home">Voltar para Home</a>
        </div>
    </main>

    <?php include '../components/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
