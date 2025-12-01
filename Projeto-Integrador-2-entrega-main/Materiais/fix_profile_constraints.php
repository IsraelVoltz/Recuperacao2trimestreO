<?php
// Script para corrigir a tabela profile - garantir que cada usuário tem seu próprio perfil

try {
    $db = new PDO("mysql:host=localhost;dbname=mmorpg_shop;charset=utf8mb4", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Iniciando correção da tabela profile...<br><br>";
    
    // Passo 1: Verificar se a tabela existe
    $result = $db->query("SHOW TABLES LIKE 'profile'");
    
    if ($result->rowCount() == 0) {
        echo "Tabela profile não existe. Criando...<br>";
        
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
        echo "✓ Tabela profile criada com sucesso!<br><br>";
    } else {
        echo "Tabela profile já existe. Verificando estrutura...<br>";
        
        // Passo 2: Verificar se há duplicatas de user_id
        $duplicates = $db->query("
            SELECT user_id, COUNT(*) as count 
            FROM profile 
            GROUP BY user_id 
            HAVING count > 1
        ")->fetchAll();
        
        if (count($duplicates) > 0) {
            echo "AVISO: Encontradas " . count($duplicates) . " duplicatas de user_id!<br>";
            echo "Limpando duplicatas...<br>";
            
            // Remover duplicatas, mantendo apenas o mais recente
            foreach ($duplicates as $dup) {
                $user_id = $dup['user_id'];
                $db->exec("
                    DELETE FROM profile 
                    WHERE user_id = $user_id 
                    AND id NOT IN (
                        SELECT id FROM (
                            SELECT id FROM profile 
                            WHERE user_id = $user_id 
                            ORDER BY updated_at DESC 
                            LIMIT 1
                        ) as t
                    )
                ");
                echo "✓ Duplicatas de user_id $user_id removidas<br>";
            }
        }
        
        // Passo 3: Verificar constraints
        $constraints = $db->query("
            SELECT CONSTRAINT_NAME 
            FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
            WHERE TABLE_NAME = 'profile' 
            AND COLUMN_NAME = 'user_id' 
            AND CONSTRAINT_NAME != 'PRIMARY'
        ")->fetchAll();
        
        $hasUniqueConstraint = false;
        foreach ($constraints as $constraint) {
            if (strpos($constraint['CONSTRAINT_NAME'], 'UNIQUE') !== false) {
                $hasUniqueConstraint = true;
            }
        }
        
        if (!$hasUniqueConstraint) {
            echo "Adicionando constraint UNIQUE em user_id...<br>";
            try {
                $db->exec("ALTER TABLE profile ADD UNIQUE KEY unique_user_id (user_id)");
                echo "✓ Constraint UNIQUE adicionado<br>";
            } catch (Exception $e) {
                // Se falhar, pode ser que já existe
                echo "Constraint já existe ou erro ao adicionar<br>";
            }
        } else {
            echo "✓ Constraint UNIQUE já existe em user_id<br>";
        }
        
        echo "<br>";
    }
    
    // Passo 4: Listar profiles atuais
    echo "Profiles atuais:<br>";
    $profiles = $db->query("
        SELECT p.id, p.user_id, u.email, p.description, p.photo IS NOT NULL as has_photo, p.created_at 
        FROM profile p 
        LEFT JOIN users u ON p.user_id = u.id 
        ORDER BY p.created_at DESC
    ")->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($profiles) == 0) {
        echo "Nenhum profile encontrado<br>";
    } else {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>User ID</th><th>Email</th><th>Descrição</th><th>Foto</th><th>Criado em</th></tr>";
        foreach ($profiles as $p) {
            echo "<tr>";
            echo "<td>" . $p['id'] . "</td>";
            echo "<td>" . $p['user_id'] . "</td>";
            echo "<td>" . $p['email'] . "</td>";
            echo "<td>" . substr($p['description'] ?? '', 0, 30) . "</td>";
            echo "<td>" . ($p['has_photo'] ? 'Sim' : 'Não') . "</td>";
            echo "<td>" . $p['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<br><br>✓ Correção concluída com sucesso!";
    
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage();
    echo "<br>Trace: <pre>" . $e->getTraceAsString() . "</pre>";
}
?>
