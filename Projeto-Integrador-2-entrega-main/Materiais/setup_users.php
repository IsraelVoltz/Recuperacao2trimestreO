<?php
try {
    $db = new PDO("mysql:host=localhost;dbname=mmorpg_shop;charset=utf8mb4", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $db->prepare("SELECT id, nome, email FROM users WHERE email IN (?, ?)");
    $stmt->execute(['admin@gmail.com', 'usuario@gmail.com']);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($users)) {
        echo "Nenhum usuário encontrado<br>";
        echo "Criando admin e usuario...<br><br>";
        
        // Criar admin
        $admin_pass = password_hash('admin', PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (nome, email, password, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute(['Admin', 'admin@gmail.com', $admin_pass]);
        echo "✓ Admin criado<br>";
        
        // Criar usuario teste
        $user_pass = password_hash('usuario', PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (nome, email, password, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute(['Usuario Teste', 'usuario@gmail.com', $user_pass]);
        echo "✓ Usuario Teste criado<br><br>";
        
        // Listar
        $stmt = $db->prepare("SELECT id, nome, email FROM users WHERE email IN (?, ?)");
        $stmt->execute(['admin@gmail.com', 'usuario@gmail.com']);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "Usuários criados:<br>";
        foreach ($users as $user) {
            echo "- {$user['nome']} ({$user['email']})<br>";
        }
    } else {
        echo "Usuários já existem:<br>";
        foreach ($users as $user) {
            echo "- {$user['nome']} ({$user['email']})<br>";
        }
    }
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
}
?>
