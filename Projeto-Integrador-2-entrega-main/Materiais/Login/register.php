<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método não permitido']);
    exit;
}

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

// Validações
if (empty($nome) || empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'error' => 'Todos os campos são obrigatórios']);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'error' => 'A senha deve ter pelo menos 6 caracteres']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'error' => 'Email inválido']);
    exit;
}

try {
    // Conectar ao banco de dados
    $db = new PDO("mysql:host=localhost;dbname=mmorpg_shop;charset=utf8mb4", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Verificar se o email já existe
    $stmt = $db->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => false, 'error' => 'Email já cadastrado']);
        exit;
    }
    
    // Hash da senha
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    
    // Inserir novo usuário
    $stmt = $db->prepare("
        INSERT INTO users (nome, email, password, created_at)
        VALUES (:nome, :email, :password, NOW())
    ");
    
    $stmt->execute([
        ':nome' => $nome,
        ':email' => $email,
        ':password' => $passwordHash
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Usuário registrado com sucesso']);
    
} catch (PDOException $e) {
    error_log("Erro ao registrar usuário: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Erro ao conectar ao banco de dados']);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Erro ao registrar usuário']);
}
?>
