<?php
try {
    $db = new PDO("mysql:host=localhost;dbname=mmorpg_shop;charset=utf8mb4", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Criar tabela se não existir
    $db->exec("
        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            game VARCHAR(100) NOT NULL,
            price_buy DECIMAL(10, 2) NOT NULL,
            price_sell DECIMAL(10, 2) NOT NULL,
            image LONGBLOB NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    echo "✓ Tabela products criada/verificada com sucesso!<br>";
    
    // Verificar estrutura
    $stmt = $db->prepare("SHOW COLUMNS FROM products");
    $stmt->execute();
    $columns = $stmt->fetchAll();
    
    echo "Colunas da tabela:<br>";
    foreach ($columns as $col) {
        echo "- {$col['Field']} ({$col['Type']})<br>";
    }
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
}
?>
