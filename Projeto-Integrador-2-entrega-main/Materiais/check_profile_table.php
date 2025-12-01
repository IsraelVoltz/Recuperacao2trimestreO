<?php
// Script para verificar e corrigir a tabela profile

try {
    $db = new PDO("mysql:host=localhost;dbname=mmorpg_shop;charset=utf8mb4", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Verificar se a tabela profile existe
    $result = $db->query("SHOW TABLES LIKE 'profile'");
    
    if ($result->rowCount() == 0) {
        echo "Criando tabela profile...<br>";
        
        $db->exec("
            CREATE TABLE profile (
                id INT PRIMARY KEY AUTO_INCREMENT,
                user_id INT NOT NULL UNIQUE,
                photo LONGBLOB,
                photo_type VARCHAR(50),
                description TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
        echo "✓ Tabela profile criada com sucesso!<br>";
    } else {
        echo "✓ Tabela profile já existe<br>";
        
        // Verificar estrutura da tabela
        $columns = $db->query("DESCRIBE profile")->fetchAll(PDO::FETCH_ASSOC);
        echo "<pre>";
        print_r($columns);
        echo "</pre>";
    }
    
    // Verificar dados na tabela
    $count = $db->query("SELECT COUNT(*) as total FROM profile")->fetch()['total'];
    echo "Total de profiles: $count<br>";
    
    // Listar alguns profiles
    $profiles = $db->query("SELECT id, user_id, description, created_at FROM profile LIMIT 5")->fetchAll();
    echo "<pre>";
    print_r($profiles);
    echo "</pre>";
    
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
}
?>
