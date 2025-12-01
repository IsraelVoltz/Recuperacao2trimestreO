<?php
header('Content-Type: application/json');

$game = trim($_GET['game'] ?? '');

if (empty($game)) {
    echo json_encode(['success' => false, 'error' => 'Game not specified']);
    exit;
}

try {
    $db = new PDO("mysql:host=localhost;dbname=mmorpg_shop;charset=utf8mb4", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Buscar produtos do jogo
    $stmt = $db->prepare("SELECT id, name, price, image FROM products WHERE game = ? ORDER BY created_at DESC");
    $stmt->execute([$game]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Converter para formato esperado pelo frontend
    foreach ($products as &$product) {
        $product['priceBuy'] = floatval($product['price']);
        $product['priceSell'] = floatval($product['price']) * 0.3; // 30% do preço de compra
        
        // Se a imagem for um caminho, ler o arquivo
        if ($product['image']) {
            $imagePath = __DIR__ . '/' . $product['image'];
            
            // Verificar se arquivo existe
            if (file_exists($imagePath)) {
                $imageData = file_get_contents($imagePath);
                $mimeType = 'image/png'; // Assumir PNG por padrão
                
                // Detectar MIME type se possível
                if (function_exists('mime_content_type')) {
                    $mimeType = mime_content_type($imagePath);
                } elseif (function_exists('finfo_file')) {
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $mimeType = finfo_file($finfo, $imagePath);
                    finfo_close($finfo);
                } else {
                    // Tentar detectar por extensão
                    if (strpos($product['image'], '.webp') !== false) $mimeType = 'image/webp';
                    elseif (strpos($product['image'], '.jpeg') !== false) $mimeType = 'image/jpeg';
                    elseif (strpos($product['image'], '.jpg') !== false) $mimeType = 'image/jpeg';
                    elseif (strpos($product['image'], '.gif') !== false) $mimeType = 'image/gif';
                }
                
                $product['img'] = 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
            } else {
                error_log("Arquivo de imagem não encontrado: " . $imagePath);
                $product['img'] = ''; // Deixar vazio se não encontrar
            }
        } else {
            $product['img'] = '';
        }
        
        unset($product['price']);
        unset($product['image']);
    }
    
    echo json_encode([
        'success' => true,
        'products' => $products
    ]);
    
} catch (PDOException $e) {
    error_log("Erro ao buscar produtos: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Erro ao buscar produtos']);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Erro ao buscar produtos']);
}
?>
