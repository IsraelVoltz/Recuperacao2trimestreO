<?php
try {
    $db = new PDO("mysql:host=localhost;dbname=mmorpg_shop;charset=utf8mb4", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Verificar se admin já existe
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute(['admin@gmail.com']);
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "Admin user already exists!";
    } else {
        // Criar usuário admin
        $email = 'admin@gmail.com';
        $password = password_hash('admin', PASSWORD_DEFAULT);
        $nome = 'Admin';
        
        $stmt = $db->prepare("INSERT INTO users (nome, email, password, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$nome, $email, $password]);
        
        echo "✓ Admin user created successfully!<br>";
        echo "Email: admin@gmail.com<br>";
        echo "Password: admin";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
