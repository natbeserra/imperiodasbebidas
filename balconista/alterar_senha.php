<?php
require_once 'auth.php'; // Inclui a lógica de autenticação
requireStaff(); // Garante que apenas a equipe acesse

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $senha_atual = $_POST['senha_atual'] ?? '';
    $nova_senha = $_POST['nova_senha'] ?? '';
    $user_id = $_SESSION['user_id'] ?? null;

    if (!$user_id) {
        $response['message'] = 'Sessão de usuário inválida.';
        echo json_encode($response);
        exit;
    }

    try {
        global $conexao;
        
        // 1. Verificar se a senha atual está correta
        $stmt = $conexao->prepare("SELECT senha FROM usuarios WHERE id = ?");
        $stmt->execute([$user_id]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha_atual, $usuario['senha'])) {
            // 2. Hash da nova senha
            $hash_nova_senha = password_hash($nova_senha, PASSWORD_DEFAULT);

            // 3. Atualizar a senha no banco de dados
            $stmt_update = $conexao->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
            if ($stmt_update->execute([$hash_nova_senha, $user_id])) {
                $response['success'] = true;
                $response['message'] = 'Senha alterada com sucesso.';
            } else {
                $response['message'] = 'Erro ao atualizar a senha no banco de dados.';
            }
        } else {
            $response['message'] = 'Senha atual incorreta.';
        }

    } catch (PDOException $e) {
        $response['message'] = 'Erro no banco de dados: ' . $e->getMessage();
    }
} else {
    $response['message'] = 'Método de requisição inválido.';
}

echo json_encode($response);
?>