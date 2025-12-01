<?php
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método não permitido']);
    exit;
}

// Validar se é admin
$loggedInUser = $_POST['loggedInUser'] ?? '';
if (empty($loggedInUser)) {
    echo json_encode(['success' => false, 'error' => 'Não autenticado']);
    exit;
}

try {
    $user = json_decode($loggedInUser, true);
    if (!$user || $user['email'] !== 'admin@gmail.com') {
        echo json_encode(['success' => false, 'error' => 'Acesso negado']);
        exit;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Erro ao validar usuário']);
    exit;
}

// Receber dados
$name = trim($_POST['name'] ?? '');
$priceBuy = floatval($_POST['priceBuy'] ?? 0);
$priceSell = floatval($_POST['priceSell'] ?? 0);
$game = trim($_POST['game'] ?? '');
$imageBase64 = $_POST['image'] ?? '';

// Validar dados
if (empty($name) || empty($game) || $priceBuy <= 0 || $priceSell <= 0 || empty($imageBase64)) {
    echo json_encode(['success' => false, 'error' => 'Dados inválidos']);
    exit;
}

try {
    // Conectar ao banco
    $db = new PDO("mysql:host=localhost;dbname=mmorpg_shop;charset=utf8mb4", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Salvar imagem em arquivo temporário e converter para base64 para armazenar
    $imageData = base64_decode(preg_replace('#^data:image/[^;]+;base64,#', '', $imageBase64));
    
    // Gerar nome único para a imagem
    $imageName = 'product_' . time() . '_' . uniqid() . '.png';
    $imagePath = __DIR__ . '/Imagens_Itens/' . $imageName;
    
    // Criar pasta se não existir
    if (!is_dir(__DIR__ . '/Imagens_Itens/')) {
        mkdir(__DIR__ . '/Imagens_Itens/', 0755, true);
    }
    
    // Salvar imagem
    if (!file_put_contents($imagePath, $imageData)) {
        throw new Exception('Erro ao salvar imagem');
    }
    
    // Inserir produto com caminho da imagem
    $stmt = $db->prepare("
        INSERT INTO products (name, game, price, image, created_at)
        VALUES (?, ?, ?, ?, NOW())
    ");
    
    // Usar o preço de compra como preço principal
    $relativePath = 'Imagens_Itens/' . $imageName;
    $stmt->execute([$name, $game, $priceBuy, $relativePath]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Produto criado com sucesso',
        'id' => $db->lastInsertId()
    ]);
    
} catch (PDOException $e) {
    error_log("Erro ao salvar produto: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Erro ao salvar no banco de dados: ' . $e->getMessage()]);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Erro ao salvar produto: ' . $e->getMessage()]);
}
?>
