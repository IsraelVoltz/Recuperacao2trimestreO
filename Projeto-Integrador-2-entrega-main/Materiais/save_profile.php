<?php
session_start();

// Verificar se o usuário está autenticado
if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Não autorizado']);
    exit;
}

require 'functions.php';

// Conectar ao banco de dados
try {
    $db = new PDO("mysql:host=localhost;dbname=mmorpg_shop;charset=utf8mb4", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    error_log("Erro conexão DB: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Erro de conexão']);
    exit;
}

$user_id = $_SESSION['user']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle SAVE (POST) - Save profile and photo
    $description = $_POST['description'] ?? '';
    $use_existing = isset($_POST['use_existing']) && $_POST['use_existing'] === 'true';
    
    try {
        // If use_existing is false, save the photo
        if (!$use_existing && isset($_FILES['photo']) && $_FILES['photo']['size'] > 0) {
            $file = $_FILES['photo'];
            $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $max_size = 5 * 1024 * 1024; // 5MB
            
            if (!in_array($file['type'], $allowed)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Tipo de arquivo inválido']);
                exit;
            }
            
            if ($file['size'] > $max_size) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Arquivo muito grande']);
                exit;
            }
            
            $photo_data = file_get_contents($file['tmp_name']);
            $photo_type = $file['type'];
            
            // Update profile with new photo
            $stmt = $db->prepare("
                INSERT INTO profile (user_id, photo, photo_type, description, created_at, updated_at)
                VALUES (:user_id, :photo, :photo_type, :description, NOW(), NOW())
                ON DUPLICATE KEY UPDATE
                    photo = :photo,
                    photo_type = :photo_type,
                    description = :description,
                    updated_at = NOW()
            ");
            
            $stmt->execute([
                ':user_id' => $user_id,
                ':photo' => $photo_data,
                ':photo_type' => $photo_type,
                ':description' => $description
            ]);
        } else {
            // Just update description without changing photo
            $stmt = $db->prepare("
                INSERT INTO profile (user_id, description, created_at, updated_at)
                VALUES (:user_id, :description, NOW(), NOW())
                ON DUPLICATE KEY UPDATE
                    description = :description,
                    updated_at = NOW()
            ");
            
            $stmt->execute([
                ':user_id' => $user_id,
                ':description' => $description
            ]);
        }
        
        echo json_encode(['success' => true, 'message' => 'Perfil salvo com sucesso']);
        
    } catch (Exception $e) {
        error_log("Erro ao salvar perfil: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Erro ao salvar']);
    }
    
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Handle GET - Load profile and photo
    try {
        $stmt = $db->prepare("SELECT photo, photo_type, description FROM profile WHERE user_id = :user_id");
        $stmt->execute([':user_id' => $user_id]);
        $profile = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($profile && $profile['photo']) {
            // Encode photo as base64 with proper MIME type
            $photo_base64 = base64_encode($profile['photo']);
            $photo_type = $profile['photo_type'] ?? 'image/jpeg';
            $data_url = "data:{$photo_type};base64,{$photo_base64}";
            
            echo json_encode([
                'success' => true,
                'photo' => $data_url,
                'description' => $profile['description'] ?? '',
                'has_photo' => true
            ]);
        } else {
            echo json_encode([
                'success' => true,
                'photo' => null,
                'description' => $profile['description'] ?? '',
                'has_photo' => false
            ]);
        }
    } catch (Exception $e) {
        error_log("Erro ao carregar perfil: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Erro ao carregar']);
    }
}
?>
