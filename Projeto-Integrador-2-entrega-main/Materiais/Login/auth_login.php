<?php
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método não permitido']);
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

// Validações
if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'error' => 'Email e senha são obrigatórios']);
    exit;
}

try {
    // Conectar ao banco de dados
    $db = new PDO("mysql:host=localhost;dbname=mmorpg_shop;charset=utf8mb4", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Buscar usuário pelo email
    $stmt = $db->prepare("SELECT id, nome, email, password FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo json_encode(['success' => false, 'error' => 'Email ou senha incorretos']);
        exit;
    }
    
    // Verificar a senha
    if (!password_verify($password, $user['password'])) {
        echo json_encode(['success' => false, 'error' => 'Email ou senha incorretos']);
        exit;
    }
    
    // Criar a sessão
    $_SESSION['user'] = [
        'id' => $user['id'],
        'nome' => $user['nome'],
        'email' => $user['email']
    ];
    
    echo json_encode([
        'success' => true,
        'message' => 'Login realizado com sucesso',
        'user' => [
            'id' => $user['id'],
            'nome' => $user['nome'],
            'email' => $user['email']
        ]
    ]);
    
} catch (PDOException $e) {
    error_log("Erro ao fazer login: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Erro ao conectar ao banco de dados']);
} catch (Exception $e) {
    error_log("Erro geral: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Erro ao fazer login']);
}
?>
